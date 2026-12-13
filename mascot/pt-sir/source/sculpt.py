"""Shared character pattern and rounded cloth junctions. All dimensions are in percent of crown height."""
import bpy, math
from mathutils.kdtree import KDTree

def shape_point(co):
    x,y,z=co
    def bell(center,width): return math.exp(-((z-center)/width)**2)
    width=1.11+.20*bell(44,10)+.12*bell(32,8)+.055*bell(80,14)
    depth=1.10+.47*bell(46,14)+.27*bell(32,9)+.13*bell(20,10)+.08*bell(82,14)
    arm=max(0,min(1,(abs(x)-14)/8));arm=arm*arm*(3-2*arm)
    width=width*(1-arm)+max(1.12,width-.13)*arm
    return (x*width, y*depth-.57*bell(45,7)+1.30*bell(33,7), z-4.9*math.sin(math.pi*max(0,min(1,z/100)))**1.3)

def fuse_parts(parts,name,voxel,rig):
    """Make a single tailored surface; transfer smooth FK weights across the junction."""
    objs=[bpy.data.objects[k] for k in parts]
    material=objs[0].data.materials[0];collection=objs[0].users_collection[0]
    points=[];faces=[];weights=[]
    for ob in objs:
        start=len(points)
        for v in ob.data.vertices:
            points.append(v.co.copy());weights.append({ob.vertex_groups[g.group].name:g.weight for g in v.groups if g.weight})
        faces.extend([tuple(start+i for i in p.vertices) for p in ob.data.polygons])
    tree=KDTree(len(points))
    for i,pt in enumerate(points):tree.insert(pt,i)
    tree.balance()
    me=bpy.data.meshes.new(name);me.from_pydata(points,[],faces);me.update()
    obj=bpy.data.objects.new('Tailored surface',me);collection.objects.link(obj)
    bpy.ops.object.select_all(action='DESELECT');obj.select_set(True);bpy.context.view_layer.objects.active=obj
    me.remesh_voxel_size=voxel;bpy.ops.object.voxel_remesh()
    smooth=obj.modifiers.new('Soften seams','SMOOTH');smooth.factor=.88;smooth.iterations=8
    bpy.ops.object.modifier_apply(modifier=smooth.name)
    dec=obj.modifiers.new('Playback density','DECIMATE');dec.ratio=.38;bpy.ops.object.modifier_apply(modifier=dec.name)
    obj.data.materials.clear();obj.data.materials.append(material);obj.parent=rig
    groups={}
    for v in obj.data.vertices:
        mix={}
        for _,i,dist in tree.find_n(v.co,5):
            for key,weight in weights[i].items():mix[key]=mix.get(key,0)+weight/(.1+dist*dist)**2
        total=sum(mix.values())
        for key,value in mix.items():
            if key not in groups:groups[key]=obj.vertex_groups.new(name=key)
            groups[key].add([v.index],value/total,'REPLACE')
    for f in obj.data.polygons:f.use_smooth=True
    obj.modifiers.new('FK skin','ARMATURE').object=rig
    for ob in objs:bpy.data.objects.remove(ob,do_unlink=True)
    obj.name=name

def finish(look,rig):
    for side in ('L','R'):
        fuse_parts(['Palm.'+side,'Thumb.'+side]+['Finger %d.'%n+side for n in range(4)],'Palm.'+side,.29,rig)
        fuse_parts(['Arm & sleeve.'+side,'Sleeve cap.'+side],'Arm & sleeve.'+side,.34,rig)
    pants='Shorts.' if look in ('tracksuit','sports-day') else 'Trouser leg.'
    fuse_parts(['Seat • full trouser yoke',pants+'L',pants+'R'],'Seat & trousers • continuous',.37,rig)
    for ob in bpy.context.scene.objects:
        if ob.type!='MESH':continue
        if ob.data.shape_keys:
            for block in ob.data.shape_keys.key_blocks:
                for v in block.data:v.co=shape_point(v.co)
            for v,k in zip(ob.data.vertices,ob.data.shape_keys.key_blocks[0].data):v.co=k.co
        else:
            for v in ob.data.vertices:v.co=shape_point(v.co)
        ob.data.update()
    bpy.context.view_layer.objects.active=rig;rig.select_set(True);bpy.ops.object.mode_set(mode='EDIT')
    for e in rig.data.edit_bones:
        a,b=e.head.copy(),e.tail.copy();e.head=shape_point(a);e.tail=shape_point(b)
    bpy.ops.object.mode_set(mode='OBJECT')
