"""Measure and render two existing native files in identical studio conditions.
blender -b -P source/profile_review.py -- previous.blend revised.blend output-directory
"""
import bpy,math,sys,json
from pathlib import Path
from mathutils import Vector
old,new,out=map(Path,sys.argv[sys.argv.index('--')+1:]);out.mkdir(exist_ok=True,parents=True)
measurements={}
def section(obj,z):
    xs=[];ys=[]
    pts=[v.co.copy() for v in obj.data.vertices]
    for edge in obj.data.edges:
        a,b=[pts[i] for i in edge.vertices]
        if (a.z<z) != (b.z<z):
            p=a.lerp(b,(z-a.z)/(b.z-a.z));xs.append(p.x);ys.append(p.y)
    return {'width':round(max(xs)-min(xs),2),'depth':round(max(ys)-min(ys),2)}
for label,path in [('previous',old),('revised',new)]:
    bpy.ops.wm.open_mainfile(filepath=str(path))
    s=bpy.context.scene;c=s.camera;obj=bpy.data.objects['Torso • tracksuit']
    newlook=label=='revised'
    measurements[label]={}
    for tag,z in [('chest',54),('belly',46),('seat',34.2)]:
        zz=z-4.9*math.sin(math.pi*z/100)**1.3 if newlook else z
        target=obj if tag!='seat' else bpy.data.objects['Seat & trousers • continuous' if newlook else 'Seat • full trouser yoke']
        measurements[label][tag]=section(target,zz)
    s.cycles.samples=180;s.cycles.adaptive_threshold=.018
    s.render.resolution_x=450;s.render.resolution_y=540;s.render.resolution_percentage=100
    for deg in [0,35,90,180]:
        rad=math.radians(deg);c.location=(1.45*math.sin(rad),-1.45*math.cos(rad),.262)
        c.rotation_euler=(Vector((0,0,.22))-c.location).to_track_quat('-Z','Y').to_euler()
        s.render.filepath=str(out/(label+str(deg)+'.png'));bpy.ops.render.render(write_still=True)
(out/'silhouette-measurements.json').write_text(json.dumps(measurements,indent=2)+'\n')
