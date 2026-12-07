<?php
$host='roungroun.com'; $public='1'; $guard=true;
function get_option($key) { global $public; return $key==='blog_public'?$public:null; }
function home_url($path) { global $host; return 'https://'.$host.$path; }
function wp_parse_url($url,$part) { return parse_url($url,$part); }
function apply_filters($name,$value) { global $guard; return $guard; }
final class RG_Performance {
    const VERSION = '1.2.4';
    const HERO_ATTACHMENT = 1523;

    public static function boot() {
        add_filter('option_rank-math-options-general', array(__CLASS__, 'production_robots'));
        add_filter('pre_update_option_rank-math-options-general', array(__CLASS__, 'production_robots'));
        add_filter('option_kirki_downloaded_font_files', array(__CLASS__, 'font_paths'));
        add_action('wp_enqueue_scripts', array(__CLASS__, 'unused_search'), PHP_INT_MAX);
        add_action('admin_post_rgperf_checks', array(__CLASS__, 'checks'));
        add_filter('do_shortcode_tag', array(__CLASS__, 'faststart_hero'), 20, 2);
        add_action('wp_enqueue_scripts', array(__CLASS__, 'trim_presentations'), 21000);
        add_action('wp_print_styles', array(__CLASS__, 'trim_presentations'), 2);
        add_action('wp_print_footer_scripts', array(__CLASS__, 'trim_presentations'), 2);
        add_filter('render_block_core/html', array(__CLASS__, 'footer_assets'), 50, 2);
    }

    /**
     * RG-112 migration incident: staging's exact blanket robots override was
     * copied to public production, while WordPress correctly allowed indexing.
     * On the configured production host only, fall back to WordPress/Rank Math
     * generated robots for THIS known override. Native admin/Woo exclusions and
     * the sitemap remain generated normally. Do not force indexing on staging,
     * override WordPress privacy, rewrite custom rules or touch other options.
     * Read filter also covers a database import which bypasses update_option;
     * save filter prevents re-saving the known bad value through normal UI.
     * Deliberate temporary production blocking can use WordPress Reading privacy
     * or rgperf_production_robots_guard=false. No public endpoint or DB writes.
     */
    public static function production_robots($options) {
        if (!is_array($options) || (string)get_option('blog_public') !== '1' ||
            !apply_filters('rgperf_production_robots_guard', true)) return $options;
        $host = strtolower((string)wp_parse_url(home_url('/'), PHP_URL_HOST));
        if (!in_array($host, array('roungroun.com', 'www.roungroun.com'), true)) return $options;
        $rules = $options['robots_txt_content'] ?? null;
        if (is_string($rules) && preg_match('~\A\s*User-agent:[ \t]*\*[ \t]*\R[ \t]*Disallow:[ \t]*/\s*\z~i', $rules)) {
            $options['robots_txt_content'] = '';
        }
        return $options;
    }

}
$bad=['robots_txt_content'=>"User-agent: *\nDisallow: /",'other'=>'preserved'];
$tests=0;
function check($ok,$name) { global $tests; $tests++; if(!$ok) throw new Exception($name); echo "PASS $name\n"; }
check(RG_Performance::production_robots($bad)===['robots_txt_content'=>'','other'=>'preserved'],'production known block removed, other options preserved');
$host='www.roungroun.com'; check(RG_Performance::production_robots($bad)['robots_txt_content']==='','www production guarded');
$host='testarea.roungroun.com'; check(RG_Performance::production_robots($bad)===$bad,'staging block preserved');
$host='other.example'; check(RG_Performance::production_robots($bad)===$bad,'unrelated host preserved');
$host='roungroun.com'; $public='0'; check(RG_Performance::production_robots($bad)===$bad,'explicit WordPress privacy respected');
$public='1'; $guard=false; check(RG_Performance::production_robots($bad)===$bad,'intentional guard opt-out respected');
$guard=true;
foreach (["User-agent: *\nDisallow: /private/", "User-agent: Googlebot\nDisallow: /", "User-agent: *\nDisallow: /\nAllow: /shop/", '', "# custom\nUser-agent: *\nDisallow: /"] as $rule) {
 $o=['robots_txt_content'=>$rule]; check(RG_Performance::production_robots($o)===$o,'custom rule preserved: '.json_encode($rule));
}
$o=['robots_txt_content'=>"  User-agent: *\r\nDisallow: / \r\n"];
check(RG_Performance::production_robots($o)['robots_txt_content']==='','CRLF/outer whitespace normalized');
check(RG_Performance::production_robots(null)===null,'malformed options passed through');
check(RG_Performance::production_robots(['other'=>1])===['other'=>1],'missing option passed through');
echo "$tests semantic checks passed\n";
