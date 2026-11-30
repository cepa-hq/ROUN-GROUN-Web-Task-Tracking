from html.parser import HTMLParser
import json
class Page(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.meta=[]; self.links=[]; self.anchors=[]; self.images=[]; self.h1=[]
        self.title=''; self.titles=[]; self.in_head=False; self.in_title=False; self.in_h1=False; self.schema=[]
        self.json_script=False; self.json_text=''; self.lang=None; self.text=[]; self.skip=0
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag=='html': self.lang=a.get('lang')
        if tag=='head':self.in_head=True
        if tag=='title' and self.in_head: self.in_title=True; self.titles.append('')
        if tag=='h1': self.in_h1=True; self.h1.append('')
        if tag=='meta': self.meta.append(a)
        if tag=='link': self.links.append(a)
        if tag=='a' and 'href' in a:self.anchors.append(a)
        if tag=='img':self.images.append({k:a.get(k) for k in ['src','alt','width','height','loading']})
        if tag=='script':
            self.json_script=a.get('type')=='application/ld+json';self.json_text=''
        if tag in ('script','style'): self.skip+=1
    def handle_endtag(self,tag):
        if tag=='head':self.in_head=False
        if tag=='title':self.in_title=False
        if tag=='h1':self.in_h1=False
        if tag=='script' and self.json_script:
            try:self.schema.append({'valid':True,'data':json.loads(self.json_text)})
            except (ValueError,TypeError):self.schema.append({'valid':False,'raw':self.json_text[:300]})
            self.json_script=False
        if tag in ('script','style'):self.skip=max(0,self.skip-1)
    def handle_data(self,s):
        if self.in_title:self.title+=s; self.titles[-1]+=s
        if self.in_h1 and self.h1:self.h1[-1]+=s
        if self.json_script:self.json_text+=s
        if not self.skip:self.text.append(s)

