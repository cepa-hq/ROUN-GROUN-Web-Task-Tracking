"""Produce an orthographic drawing reference with a scale in pattern units.
Run with standard Python + Pillow. Requires blender on PATH.
"""
from pathlib import Path
from PIL import Image,ImageDraw,ImageFont
import tempfile,subprocess
root=Path(__file__).resolve().parents[1]
def f(size,b=False):return ImageFont.truetype('DejaVuSans'+('-Bold' if b else '')+'.ttf',size)
with tempfile.TemporaryDirectory() as d:
    script="""import bpy,math
from mathutils import Vector
s=bpy.context.scene;c=s.camera;t=Vector((0,0,.224));s.render.resolution_x=420;s.render.resolution_y=660;s.render.resolution_percentage=100;c.data.ortho_scale=.528;s.cycles.samples=96
for i in range(3):
 a=i*math.pi/2;c.location=(math.sin(a),-math.cos(a),.224);c.rotation_euler=(t-c.location).to_track_quat('-Z','Y').to_euler()
 s.render.filepath=FOLDER+'/'+str(i)+'.png';bpy.ops.render.render(write_still=True)
""".replace('FOLDER',repr(d))
    subprocess.run(['blender','-b','-t','6',str(root/'models/pt-sir-tracksuit.blend'),'--python-expr',script],check=True,stdout=subprocess.DEVNULL)
    paper='#f8f4eb';wine='#632e38';ink='#443b36'
    im=Image.new('RGB',(1580,975),paper);p=ImageDraw.Draw(im)
    p.text((44,23),'PT Sir  /  construction sheet',font=f(41,True),fill=wine)
    p.text((46,86),'Orthographic model views  ·  100 units = soles to bare crown  ·  measure before adding headwear',font=f(22),fill=ink)
    left=[214,654,1094];top=140
    for x,label in zip(left,['Front','Profile','Back']):
        p.text((x+150,top),label,font=f(22,True),fill=wine)
        p.line((x+210,top+36,x+210,top+696),fill='#d6cdbf',width=1)
    def y(z):return round(top+36+330+(56-z)*5)
    for z,label in [(110,'110'),(100,'100  Crown'),(90,'90'),(82.8,'82.8  Eyes'),(80,'80'),(70,'70'),(57.5,'57.5  Chin'),(60,'60'),(50,'50'),(40,'40'),(31.7,'31.7  Hip pivot'),(30,'30'),(19.3,'19.3  Knee'),(10,'10'),(0,'0  Sole')]:
        p.line((207,y(z),1544,y(z)),fill='#dbcfc0',width=1)
        p.text((44,y(z)-9),label,font=f(15),fill=ink)
    for i,x in enumerate(left):
        layer=Image.open(Path(d)/(str(i)+'.png')).convert('RGBA');im.paste(layer,(x,top+36),layer)
    p.text((44,900),'Drawing unit = desired bare-crown height ÷ 100. The 40 cm studio master uses 4 mm per unit.',font=f(23),fill=wine)
    im.save(root/'review/construction-sheet.png',optimize=True)
