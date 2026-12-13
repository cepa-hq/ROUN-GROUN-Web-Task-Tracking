"""Reopen each native file, check structure and FK evaluation, then render eight azimuths.
Run: blender -b -t 8 --python-exit-code 1 -P source/verify.py
"""
import bpy, sys, json, math, hashlib
import numpy as np
from pathlib import Path
from mathutils import Vector
ROOT=Path(__file__).resolve().parents[1]
def verts(ob,dg):
    ev=ob.evaluated_get(dg)
    a=np.empty(len(ev.data.vertices)*3,dtype=np.float32);ev.data.vertices.foreach_get('co',a)
    matrix=np.array(ev.matrix_world);return a.reshape(-1,3)@matrix[:3,:3].T+matrix[:3,3]
def snapshot(meshes,dg):return {o.name:verts(o,dg) for o in meshes}
def maxima(a,b):return {k:float(np.linalg.norm(a[k]-b[k],axis=1).max()) for k in a}
def check(p):
    bpy.ops.wm.open_mainfile(filepath=str(p))
    s=bpy.context.scene;r=next(o for o in s.objects if o.type=='ARMATURE');meshes=[o for o in s.objects if o.type=='MESH']
    missing=bpy.utils.blend_paths(absolute=True);assert all(Path(x).exists() for x in missing if x),missing
    for ob in meshes:
        assert ob.parent==r and len(ob.data.polygons)>0,ob.name
        assert not ob.data.validate(verbose=False,clean_customdata=False),ob.name
        assert len(ob.data.materials)>0 and all(ob.data.materials),ob.name
        assert all(abs(sum(g.weight for g in v.groups)-1)<.0001 for v in ob.data.vertices),ob.name
        assert all(g.name in r.data.bones for g in ob.vertex_groups)
    assert len(r.data.bones)==20
    for mat in bpy.data.materials:
        if mat.use_nodes: assert all(n.type!='BUMP' for n in mat.node_tree.nodes),mat.name
    dg=bpy.context.evaluated_depsgraph_get();s.frame_set(1)
    base=snapshot(meshes,dg);head=base['Head • pear silhouette']
    assert abs(head[:,2].max()-.40)<.0001 and abs(head[:,2].min()-.23016)<.0008
    assert all(np.isfinite(a).all() for a in base.values())
    assert min(a[:,2].min() for a in base.values())>=-.0001
    maxdelta=0.;handmoved=0.;frames=[7,15,23,31,40,48]
    for f in frames:
        s.frame_set(f);dist=maxima(base,snapshot(meshes,dg))
        for ob in meshes:
            if 'Hand.R' not in ob.vertex_groups:maxdelta=max(maxdelta,dist[ob.name])
        handmoved=max(handmoved,dist['Palm.R'])
    assert maxdelta<1e-7 and handmoved>.001,(maxdelta,handmoved)
    s.frame_set(1);s.view_layers[0].update()
    def pose(bone,angle):
        b=r.pose.bones[bone];b.rotation_mode='XYZ';b.rotation_euler.x=math.radians(angle);s.view_layers[0].update()
    pose('Forearm.L',25)
    elbow_motion=maxima(base,snapshot(meshes,dg));assert elbow_motion['Palm.L']>.003 and elbow_motion['Head • pear silhouette']<1e-7
    pose('Forearm.L',0);pose('Shin.R',30)
    knee=maxima(base,snapshot(meshes,dg));assert knee['Outsole.R']>.003 and knee['Outsole.L']<1e-7
    pose('Shin.R',0);pose('Head',15)
    nod=maxima(base,snapshot(meshes,dg));assert nod['Eye.R']>.002 and nod['Outsole.L']<1e-7
    pose('Head',0);eye=bpy.data.objects['Eye.R'];eye.data.shape_keys.key_blocks['Blink'].value=1;s.view_layers[0].update()
    assert np.ptp(verts(eye,dg)[:,2])<.15*np.ptp(base['Eye.R'][:,2])
    eye.data.shape_keys.key_blocks['Blink'].value=0
    r.scale*=2;s.view_layers[0].update();assert np.allclose(verts(bpy.data.objects['Head • pear silhouette'],dg),head*2,atol=1e-6)
    r.scale*=.5;s.view_layers[0].update()
    look=p.stem.removeprefix('pt-sir-');directory=ROOT/'review'/'frames'/look;directory.mkdir(parents=True,exist_ok=True)
    cam=s.camera;target=Vector((0,0,.224));s.render.resolution_x=300;s.render.resolution_y=340;s.render.resolution_percentage=100
    s.cycles.samples=80;s.cycles.use_denoising=False
    for deg in range(0,360,45):
        rad=math.radians(deg);cam.location=(1.4*math.sin(rad),-1.4*math.cos(rad),.265)
        cam.rotation_euler=(target-cam.location).to_track_quat('-Z','Y').to_euler()
        s.render.filepath=str(directory/f'{deg:03}.png');bpy.ops.render.render(write_still=True)
    return {'file':p.name,'sha256':hashlib.sha256(p.read_bytes()).hexdigest(),'mesh_objects':len(meshes),'faces':sum(len(o.data.polygons) for o in meshes),'bones':len(r.data.bones),'bare_crown_metres':round(float(head[:,2].max()),6),'wave_frames':frames,'max_non_wrist_displacement_metres':maxdelta,'max_palm_displacement_mm':round(1000*handmoved,2),'arm_knee_head_blink_and_scale':'passed','azimuths_degrees':list(range(0,360,45)),'external_paths':missing}
if __name__=='__main__':
    results=[check(p) for p in sorted((ROOT/'models').glob('*.blend'))]
    assert len(results)==6
    (ROOT/'review/checks.json').write_text(json.dumps(results,indent=2)+'\n')
    print('PASS',len(results),'models')
