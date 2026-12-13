"""Lay out Blender-rendered views. Run with Python and Pillow after verify.py."""
from PIL import Image,ImageDraw,ImageFont
from pathlib import Path
import math
BASE=Path(__file__).resolve().parents[1];D=BASE/'review'
def font(size,bold=False):
    try:return ImageFont.truetype('DejaVuSans'+('-Bold' if bold else '')+'.ttf',size)
    except OSError:return ImageFont.load_default(size=size)
wine='#632e38';ink='#3c302e';paper='#f8f3e9'
items=[('tracksuit','Tracksuit'),('presenter','Presenter'),('sports-day','Sports day'),('cricket','Cricket'),('monsoon','Monsoon'),('camp','Camp')]
def paste_render(im,look,angle,xy,size):
    part=Image.open(D/'frames'/look/f'{angle:03}.png').convert('RGBA').resize(size,Image.Resampling.LANCZOS);im.paste(part,xy,part)
im=Image.new('RGB',(1940,1780),paper);p=ImageDraw.Draw(im)
p.text((30,22),'PT Sir  /  360° wardrobe review',font=font(38,True),fill=wine)
for j in range(8):p.text((175+j*216,94),f'{j*45}°',font=font(21),fill=ink)
for i,(look,label) in enumerate(items):
    y=139+270*i
    p.line((28,y,1912,y),fill='#d9cbbc',width=2);p.text((24,y+95),label,font=font(17,True),fill=wine)
    for j in range(8):paste_render(im,look,j*45,(140+j*218,y+5),(215,245))
im.save(D/'turnarounds.jpg',quality=90,optimize=True)
im=Image.new('RGB',(1440,580),paper);p=ImageDraw.Draw(im)
p.text((30,22),'PT Sir  /  wardrobe models',font=font(37,True),fill=wine)
for i,(look,label) in enumerate(items):
    paste_render(im,look,0,(i*235+14,125),(230,280));p.text((i*235+26,425),label,font=font(23,True),fill=wine)
im.save(D/'wardrobe.jpg',quality=90,optimize=True)
# Exact orthographic drawings based on model camera equations (300x340 px source).
im=Image.new('RGB',(1500,1040),paper);p=ImageDraw.Draw(im)
p.text((36,26),'PT Sir   /   proportion plate',font=font(40,True),fill=wine)
p.text((38,90),'100 units from soles to bare crown   •   master puppet 40 cm   •   front, left profile and back',font=font(22),fill=ink)
for i,(angle,label) in enumerate([(0,'Front'),(90,'Profile'),(180,'Back')]):
    rendered=Image.open(D/'frames'/'tracksuit'/f'{angle:03}.png').convert('RGBA')
    # Scale both axes uniformly to retain the proportions from Blender.
    rendered=rendered.resize((465,527),Image.Resampling.LANCZOS);im.paste(rendered,(12+i*490,185),rendered)
    p.text((176+i*490,730),label,font=font(24,True),fill=wine)
p.line((30,804,1470,804),fill='#d9cbbc',width=2)
for x,title,st in [(45,'Body','0 soles · 6.3 ankle · 19.3 knee · 31.7 hip'),(550,'Upper body','55.4 shoulder · 57.5 chin · 82.8 eyes'),(1060,'Head','100 crown · 102.8 beret top')]:
    p.text((x,844),title,font=font(23,True),fill=wine);p.text((x,890),st,font=font(20),fill=ink)
p.text((45,965),'Scale every measurement by desired bare-crown height ÷ 100. See BRAND.md for horizontal and depth measurements.',font=font(20),fill=ink)
im.save(D/'proportions.jpg',quality=91,optimize=True)
