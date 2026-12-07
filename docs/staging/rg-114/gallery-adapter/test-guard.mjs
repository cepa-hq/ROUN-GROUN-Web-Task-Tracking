import fs from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
const fixture=JSON.parse(fs.readFileSync(new URL('./gallery-public-fixture.json',import.meta.url)));
const guard=fs.readFileSync(new URL('./guard.js',import.meta.url),'utf8').replaceAll('__RG_IMAGES__','incoming');
const run=vm.runInNewContext('(function(incoming){'+guard+'return "rebuild";})');
let count=0;
function harness(){
 const data=structuredClone(fixture),calls=[];
 const image=a=>({getAttribute:n=>a[n]??null});
 const frames=data.frames.map(a=>({matches:()=>true,querySelector:s=>s==='video,iframe'?null:image(a)}));
 const thumbs=data.thumbs.map(a=>({matches:()=>true,querySelector:()=>image(a)}));
 const ctx={is_grid_layout:false,_item:[{closest:()=>({})}],_slider:{find:()=>({get:()=>({children:frames})})},_thumbnail:{find:()=>({get:()=>({children:thumbs})})},swiperSlider:{slideTo:(...a)=>calls.push(['slide',...a])}};
 for(const name of ['init','imagesLoaded','hasVideo','removeLoading'])ctx[name]=()=>calls.push(name);
 return{ctx,data,calls,frames,run:()=>run.call(ctx,data.images)};
}
function check(label,mutate,keep=false){const h=harness();mutate?.(h);const value=h.run();assert.equal(value,keep?undefined:'rebuild',label);assert.equal(h.calls.length,keep?5:0,label+' native side effects');count++;console.log('PASS '+label);return h;}
const same=check('real server gallery survives identical default variation',null,true);
assert.deepEqual(same.calls[0],['slide',0,0]);
check('new colour rebuilds normally',h=>h.data.images[0].src='/green.webp');
check('caption changes rebuild normally',h=>h.data.images[0].caption='Changed');
check('alt changes rebuild normally',h=>h.data.images[0].alt='Changed');
check('full resolution zoom changes rebuild normally',h=>h.data.images[0].full_src='/zoom-new.webp');
check('responsive image changes rebuild normally',h=>h.data.images[0].srcset+=' /new.webp 400w');
check('sizes changes rebuild normally',h=>h.data.images[0].sizes='400px');
check('thumbnail changes rebuild normally',h=>h.data.images[0].gallery_thumbnail_src='/new-thumb.webp');
check('reordered gallery rebuilds normally',h=>h.data.images.reverse());
check('different gallery count rebuilds normally',h=>h.data.images.pop());
check('video galleries use native handling',h=>h.data.images[0].rtwpvg_video_link='/clip.mp4');
check('existing embedded media uses native handling',h=>h.frames[0].querySelector=()=>({}));
check('grid galleries use native handling',h=>h.ctx.is_grid_layout=true);
check('unknown extra parameters use native handling',h=>h.data.images[0].extra_params='data-other="x"');
check('unknown gallery host uses native handling',h=>h.ctx._item[0].closest=()=>null);
check('missing thumbnail wrapper uses native handling',h=>h.ctx._thumbnail.find=()=>({get:()=>null}));
check('unexpected DOM errors fail to native handling',h=>h.ctx._slider.find=()=>{throw Error('Unexpected')});
const uninitialized=harness();delete uninitialized.ctx.swiperSlider;assert.equal(uninitialized.run(),undefined);assert.equal(uninitialized.calls.length,4);count++;console.log('PASS native initialization retained without an existing Swiper');
console.log(count+' gallery preservation checks passed');
