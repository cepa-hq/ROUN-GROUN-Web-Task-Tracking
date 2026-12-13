"""Build the six PT Sir puppets in Blender 4.3. Run from any directory.
blender -b -P source/build.py -- tracksuit   (omit the outfit to build all)
"""
from pathlib import Path
import bpy, bmesh, json, math, sys
from math import sin, cos, pi, sqrt, exp
from mathutils import Vector, Quaternion
BASE=Path(__file__).resolve().parents[1]
sys.path.insert(0,str(BASE/'source'))
import sculpt
LOOKS=('tracksuit','presenter','sports-day','cricket','monsoon','camp')
# Pattern coordinates are one percent of bare crown height, +Z up, -Y forward.
S=.004
V=Vector
def xyz(x): return V(x)
def linear(s):
    t=int(s,16)/255
    return t/12.92 if t<=.04045 else ((t+.055)/1.055)**2.4
def rgb(hexcode):return tuple(linear(hexcode[i:i+2]) for i in (0,2,4))+(1,)
def material(name,colour,kind='matte',rough=.58):
    m=bpy.data.materials.new(name); m.diffuse_color=rgb(colour);m.use_nodes=True
    nodes=m.node_tree.nodes;links=m.node_tree.links
    bs=nodes.get('Principled BSDF');bs.inputs['Base Color'].default_value=m.diffuse_color;bs.inputs['Roughness'].default_value=rough
    if kind=='metal':bs.inputs['Metallic'].default_value=.82
    if kind in ('cloth','felt','skin','plaid'):
        bs.inputs['Sheen Weight'].default_value=.14 if kind!='skin' else .025
        bs.inputs['Specular IOR Level'].default_value=.32
        coord=nodes.new('ShaderNodeTexCoord')
        if kind=='plaid':
            prev=None
            for direction in ('X','Z'):
                wave=nodes.new('ShaderNodeTexWave');wave.bands_direction=direction;wave.inputs['Scale'].default_value=.065
                links.new(coord.outputs['Object'],wave.inputs['Vector'])
                mix=nodes.new('ShaderNodeMixRGB');mix.blend_type='MULTIPLY';mix.inputs[1].default_value=rgb('C59D86');mix.inputs[2].default_value=rgb('793C46')
                if prev:links.new(prev,mix.inputs[1])
                links.new(wave.outputs['Fac'],mix.inputs[0]);prev=mix.outputs[0]
            links.new(prev,bs.inputs['Base Color'])
    return m
def palette():
    specs={'Skin':('F7DFC2','skin',.45),'Wine':('873F49','cloth',.48),'Rib':('713440','felt',.76),'Cream':('EEE1C4','cloth',.67),'Gold':('D6AA58','metal',.27),'Shade':('49382B','matte',.67),'Forest':('304C3B','felt',.81),'Crimson':('BE3342','felt',.74),'Mocha':('472C25','felt',.66),'Eye':('33251F','matte',.21),'Mouth':('512827','matte',.8),'Tongue':('CF827B','matte',.64),'Sole':('BCA78D','matte',.7),'Ivory':('F6EEDA','cloth',.64),'Blue':('A7BCC3','cloth',.7),'Coal':('493F40','cloth',.71),'Leather':('643736','matte',.37),'Ochre':('D6A03E','cloth',.55),'Rain':('DEA934','matte',.42),'Olive':('5C6346','cloth',.78),'Plaid':('985D49','plaid',.78),'Warm':('EFBD67','matte',.32),'Field':('EBDFCE','matte',.81),'Ball':('9F4149','matte',.39)}
    return {k:material(k,*v) for k,v in specs.items()}
def group(name):
    global coll
    coll=bpy.data.collections.get(name)
    if not coll:
        coll=bpy.data.collections.new(name);bpy.context.scene.collection.children.link(coll)
def object_mesh(name,verts,faces,mat,bone,weights=None,smooth=True):
    me=bpy.data.meshes.new(name);me.from_pydata(verts,[],faces);me.update()
    bm=bmesh.new();bm.from_mesh(me);bmesh.ops.recalc_face_normals(bm,faces=list(bm.faces));bm.to_mesh(me);bm.free()
    ob=bpy.data.objects.new(name,me);coll.objects.link(ob);me.materials.append(M[mat])
    for f in me.polygons:f.use_smooth=smooth
    if bone:
        ob.parent=rig
        if weights is None:
            g=ob.vertex_groups.new(name=bone);g.add(list(range(len(verts))),1,'REPLACE')
        else:
            gs={}
            for i,d in enumerate(weights):
                for k,v in d.items():
                    if v<=0:continue
                    if k not in gs:gs[k]=ob.vertex_groups.new(name=k)
                    gs[k].add([i],v,'REPLACE')
        ob.modifiers.new('FK skin','ARMATURE').object=rig
    return ob
def rings(name,rows,mat,bone,ws=None,smooth=True):
    n=len(rows[0]);v=[tuple(p) for row in rows for p in row];f=[]
    for j in range(len(rows)-1):
        for i in range(n):
            k=j*n+i;l=j*n+(i+1)%n;f.append((k,l,l+n,k+n))
    f.extend([tuple(reversed(range(n))),tuple(range(len(v)-n,len(v)))])
    return object_mesh(name,v,f,mat,bone,[d for d in ws for _ in range(n)] if ws else None,smooth)
def oval(name,center,radii,mat,bone,rot=None,n=28,steps=16):
    c=V(center);rows=[]
    for j in range(steps+1):
        lat=-pi/2+.002+(pi-.004)*j/steps
        row=[]
        for i in range(n):
            a=2*pi*i/n;p=V((radii[0]*cos(lat)*cos(a),radii[1]*cos(lat)*sin(a),radii[2]*sin(lat)))
            row.append(c+(rot@p if rot else p))
        rows.append(row)
    return rings(name,rows,mat,bone)
def lathe(name,profile,mat,bone,n=48):
    if len(profile)>=4:
        for _ in range(2):
            out=[profile[0]]
            for a,b in zip(profile,profile[1:]):
                out.extend(tuple((1-u)*x+u*y for x,y in zip(a,b)) for u in (.25,.75))
            profile=out+[profile[-1]]
    return rings(name,[[V((cx+rx*cos(i*2*pi/n),cy+ry*sin(i*2*pi/n),z)) for i in range(n)] for z,rx,ry,cx,cy in profile],mat,bone)
def interp(keys,t):
    t=min(len(keys)-1.000001,max(0,t));i=int(t);u=t-i
    a,b,c,d=[V(keys[max(0,min(len(keys)-1,q))]) for q in (i-1,i,i+1,i+2)]
    return .5*((2*b)+(-a+c)*u+(2*a-5*b+4*c-d)*u*u+(-a+3*b-3*c+d)*u*u*u)
def stroke(name,points,radii,mat,bone,n=10,samples=4):
    rows=[];last=len(points)-1;anchor=None
    for j in range(last*samples+1):
        t=j/samples;i=min(int(t),last-1);u=t-i;c=interp(points,t)
        tangent=(interp(points,t+.003)-interp(points,t-.003)).normalized()
        if anchor is None:anchor=V((0,1,0)) if abs(tangent.y)<.86 else V((1,0,0))
        cross=tangent.cross(anchor).normalized();side=cross.cross(tangent).normalized()
        anchor=side;r=max(.014,radii[i]*(1-u)+radii[i+1]*u)
        rows.append([c+r*(side*cos(2*pi*k/n)+cross*sin(2*pi*k/n)) for k in range(n)])
    return rings(name,rows,mat,bone)
def tube(name,points,r,mat,bone):return stroke(name,points,[r]*len(points),mat,bone,8,3)
def loop(name,rx,ry,z,cx,cy,width,mat,bone):
    pts=[(cx+rx*cos(2*pi*i/36),cy+ry*sin(2*pi*i/36),z) for i in range(37)]
    return tube(name,pts,width,mat,bone)
def bone_def():
    bones={'Root':((0,0,0),(0,0,8),None),'Hips':((0,0,32),(0,0,44),'Root'),'Spine':((0,0,44),(0,0,56),'Hips'),'Chest':((0,0,56),(0,0,63),'Spine'),'Neck':((0,0,63),(0,0,67),'Chest'),'Head':((0,0,67),(0,0,97),'Neck')}
    for s,k in [(-1,'R'),(1,'L')]:
        shoulder=(s*11,0,60);elbow=(s*21,-1,51 if s<0 else 49);wrist=(s*25,-4,62 if s<0 else 39)
        tip=(s*26,-4,69 if s<0 else 33)
        for name,a,b,parent in [('Clavicle',(0,0,60),shoulder,'Chest'),('UpperArm',shoulder,elbow,'Clavicle.'+k),('Forearm',elbow,wrist,'UpperArm.'+k),('Hand',wrist,tip,'Forearm.'+k),('Thigh',(s*6.4,0,36),(s*7.1,-.55,22),'Hips'),('Shin',(s*7.1,-.55,22),(s*7.3,0,7),'Thigh.'+k),('Foot',(s*7.3,0,7),(s*7.3,-9,3),'Shin.'+k)]:
            bones[name+'.'+k]=(a,b,parent)
    return bones
def skeleton():
    global rig,B
    B=bone_def();arm=bpy.data.armatures.new('PT Sir · FK');rig=bpy.data.objects.new('PT Sir | FK controls',arm);coll.objects.link(rig);bpy.context.view_layer.objects.active=rig;rig.select_set(True);bpy.ops.object.mode_set(mode='EDIT')
    for name,(a,b,parent) in B.items():
        e=arm.edit_bones.new(name);e.head=a;e.tail=b
        if parent:e.parent=arm.edit_bones[parent]
        e.use_deform=name!='Root'
    bpy.ops.object.mode_set(mode='OBJECT');arm.display_type='STICK';rig.show_in_front=False
    rig['Scale key']='100 pattern units = 0.40 m sole to bare crown. Uniformly scale the rig.'
    rig.scale=(S,)*3
def limb(name,a,bend,c,rad,mat,upper,lower,t0=0,t1=1):
    a,b,c=map(V,(a,bend,c));rows=[];ws=[]
    for j in range(25):
        t=t0+(t1-t0)*j/24
        # Round the joint with a tangent-continuous arc.
        if t < .30:
            p=a.lerp(b,t*2);tangent=(b-a).normalized()
        elif t > .70:
            p=b.lerp(c,(t-.5)*2);tangent=(c-b).normalized()
        else:
            f=(t-.30)/.40;p0=b.lerp(a,.40);p2=b.lerp(c,.40)
            p=(1-f)**2*p0+2*f*(1-f)*b+f*f*p2
            tangent=((1-f)*(b-p0)+f*(p2-b)).normalized()
        u=tangent.cross(V((0,1,0))).normalized();v=tangent.cross(u)
        k=min(3.999,t*4);i=int(k);radius=rad[i]+(rad[i+1]-rad[i])*(k-i)
        if upper.startswith('UpperArm'):
            radius*=1.04+.19*sin(pi*t)**2
        else:
            radius*=1.04+.15*exp(-((t-.23)/.23)**2)+.20*exp(-((t-.69)/.15)**2)
        rows.append([p+radius*(u*cos(2*pi*l/24)+v*sin(2*pi*l/24)) for l in range(24)])
        weight=max(0,min(1,(t-.39)/.22));ws.append({upper:1-weight,lower:weight})
    return rings(name,rows,mat,upper,ws)
# Bare head is a mildly bottom-heavy pear with a broad forehead and rounded jaw.
def hshape(q):
    r=sqrt(max(.00001,1-q*q))
    return 16.9*r*(1-.19*q),13.25*r*(1-.11*q)
def face_y(x,z):
    rx,ry=hshape((z-81)/19)
    return -ry*sqrt(max(.01,1-(x/rx)**2))
def facept(x,z,offset):return (x,face_y(x,z)-offset,z)
def relief(name,points,r,mat,bone='Head'):
    return stroke(name,[facept(x,z,off) for x,z,off in points],r,mat,bone)
def face():
    group('02 • Face & expression');rows=[]
    for j in range(45):
        q=sin(-pi/2+.002+(pi-.004)*j/44);rx,ry=hshape(q)
        rows.append([(rx*cos(i*pi/40),ry*sin(i*pi/40),81+19*q) for i in range(80)])
    rings('Head • pear silhouette',rows,'Skin','Head')
    oval('Neck',(0,0,63.7),(5.1,4.7,5.2),'Skin','Neck')
    for s,k in [(-1,'R'),(1,'L')]:
        x=s*6.35;z=84.6;center=facept(x,z,.18)
        rot=Quaternion((0,0,1),s*.33)
        ob=oval('Eye.'+k,center,(2.16,1.17,2.77),'Eye','Head',rot)
        ob.shape_key_add(name='Open');key=ob.shape_key_add(name='Blink')
        for point in key.data:point.co.z=z+(point.co.z-z)*.055
        relief('Brow.'+k,[(s*2.8,89.1,.28),(s*5.3,90.7,.6),(s*7.6,90.75,.6),(s*9.4,89.9,.28)],[.05,.73,.57,.06],'Mocha')
        relief('Moustache curl.'+k,[(s*.22,79.2,.35),(s*1.5,78.8,1.05),(s*3.9,78.1,1.18),(s*5.8,78.6,.87),(s*7.05,80.0,.3)],[.08,.88,1.01,.57,.05],'Mocha')
    # Curved mouth applique follows facial depth in fine vertical columns.
    def patch(name,width,upper,lower,off,mat):
        verts=[];faces=[]
        for j in range(29):
            u=-1+2*j/28;top=upper(u);low=lower(u);x=width*u
            for i in range(5):verts.append(facept(x,low+(top-low)*i/4,off))
        n=len(verts);verts+= [(x,y+.32,z) for x,y,z in verts]
        for j in range(28):
            for i in range(4):
                a=j*5+i;f=(a,a+5,a+6,a+1);faces += [f,tuple(k+n for k in reversed(f))]
        edge=list(range(0,145,5))+[141,142,143,144]+list(range(139,3,-5))+[3,2,1]
        for a,b in zip(edge,edge[1:]+edge[:1]):faces.append((a,b,b+n,a+n))
        object_mesh(name,verts,faces,mat,'Head')
    patch('Smile • open',5.35,lambda u:75.35+1.75*u*u,lambda u:71.3+5.75*u*u,.34,'Mouth')
    patch('Smile • tongue',2.9,lambda u:72.82+.18*cos(u*pi),lambda u:71.7+.92*u*u,.51,'Tongue')
def badge():
    # Model in the local X/Z plane, then rotate all badge points onto the beret.
    C=V((7.1,-9.9,96.3));rot=Quaternion((0,0,1),.40)
    def pt(x,y,z):return C+rot@V((x,y,z))
    def pin(name,rx,rz,front,back,mat,bone='Head'):
        rows=[[pt(rx*cos(2*pi*i/80),y,rz*sin(2*pi*i/80)) for i in range(80)] for y in [back,front]]
        return rings(name,rows,mat,bone,smooth=False)
    disc=pin('Badge • cut brass',2.43,2.43,-.52,.20,'Gold',None)
    # The letter contours actually cut the medallion; a recessed dark backing catches light.
    paths=json.loads((BASE/'source/wordmark.json').read_text())
    cv=bpy.data.curves.new('Wordmark die','CURVE');cv.dimensions='2D';cv.fill_mode='BOTH';cv.extrude=.55
    for loops,width,height in zip(paths,[3.31,3.64],[.64,-.49]):
        for contour in loops:
            sp=cv.splines.new('POLY');sp.points.add(len(contour)-1)
            for p,(x,y) in zip(sp.points,contour):p.co=(x*width,y*width+height,0,1)
            sp.use_cyclic_u=True
    die=bpy.data.objects.new('Wordmark temporary die',cv);coll.objects.link(die);die.location=pt(0,-.30,0)
    die.rotation_euler=(pi/2,0,.40)
    bpy.ops.object.select_all(action='DESELECT');die.select_set(True);bpy.context.view_layer.objects.active=die;bpy.ops.object.convert(target='MESH')
    mod=disc.modifiers.new('Engrave actual wordmark','BOOLEAN');mod.operation='DIFFERENCE';mod.object=die
    bpy.context.view_layer.objects.active=disc;bpy.ops.object.modifier_apply(modifier=mod.name)
    bpy.data.objects.remove(die,do_unlink=True)
    disc.parent=rig;vg=disc.vertex_groups.new(name='Head');vg.add(list(range(len(disc.data.vertices))),1,'REPLACE');disc.modifiers.new('FK skin','ARMATURE').object=rig
    pin('Badge • recessed backing',2.40,2.40,.09,.23,'Shade')
    for s in [-1,1]:
        arc=[pt(s*x,-.5,z) for x,z in [(.1,-2.65),(1.65,-2.21),(2.65,-.95),(2.78,.58),(2.29,1.97)]]
        tube('Wreath stem',arc,.12,'Gold','Head')
        for j in range(6):
            ang=(-75+j*23)*pi/180;x=s*2.64*cos(ang);z=2.64*sin(ang)
            vec=V((s*(-sin(ang)*.48+.30),0,cos(ang)*.6+.16))
            p=pt(x,-.53,z);worldvec=rot@vec
            oval('Laurel leaf',p+worldvec*.33,(.22,.13,.55),'Gold','Head',V((0,0,1)).rotation_difference(worldvec.normalized()),16,8)
    oval('Wreath knot',pt(0,-.58,-2.6),(.41,.22,.26),'Gold','Head',rot,16,8)
    shaft=[pt(0,-.05,2.0),pt(.17,.1,4.3),pt(.45,.25,8.5),pt(1.20,.4,13.7)]
    tube('Hackle • shaft',shaft,.14,'Crimson','Head')
    stroke('Hackle • brass ferrule',[pt(0,-.05,2),pt(.11,0,3.22)],[.48,.40],'Gold','Head',16)
    for side in (-1,1):
        for j in range(29):
            t=j/29;z=3.05+9.6*t;x=.13+.95*t;w=(sin(pi*(.05+.91*t))**.74)*1.35+.09
            p0=pt(x,.12,z);p1=pt(x+side*w*.64,.10,z+.91);p2=pt(x+side*w,.08,z+2.0*(1-.25*t))
            stroke('Hackle barb',[p0,p1,p2],[.20,.19,.02],'Crimson','Head',6,2)
def hat(look):
    group('04 • Headwear')
    if look in ('tracksuit','presenter','sports-day'):
        pf=[(91.8,13.1,10.1,0,.08),(92.2,14,10.65,0,.1),(93.7,14.1,10.7,0,.1)]
        lathe('Beret • leather binding',pf,'Shade','Head')
        lathe('Beret • sloped felt',[(93,14.1,10.85,-.25,.22),(94,15.5,11.1,-.75,.44),(95.7,16.2,11.2,-1.25,.65),(98.2,15.3,10.55,-2.15,.92),(100.3,12.8,9.2,-2.7,1.1),(102,8.0,6.7,-3.25,1.15),(102.8,1.0,1,-3.3,1.1)],'Forest','Head',64)
        badge()
    elif look=='cricket':
        lathe('Sunhat • brim',[(92.8,19.45,15.6,0,0),(93.2,19.6,15.8,0,0),(94,16.9,13.6,0,0),(95,13.1,10.4,0,0)],'Ivory','Head')
        loop('Sunhat • wine binding',19.45,15.6,93,0,0,.32,'Wine','Head')
        lathe('Sunhat • crown',[(94.6,13.3,10.5,0,0),(97.4,13.5,10.5,0,0),(100,12,9.4,0,0),(102,7.8,6.1,0,0),(102.4,1,.7,0,0)],'Cream','Head')
        lathe('Hatband',[(95,13.45,10.65,0,0),(96.7,13.55,10.68,0,0)],'Wine','Head')
    elif look=='camp':
        lathe('Beanie • crown',[(92.4,14,10.8,0,0),(96,15.1,11.5,0,0),(99,13.7,10.7,0,.3),(102,9.2,7.6,0,1),(104,3,3,0,1.7)],'Wine','Head')
        lathe('Beanie • folded brim',[(92.1,14.1,10.8,0,0),(93,14.6,11.15,0,0),(96.2,15.25,11.7,0,0)],'Rib','Head')
        for i in range(60):
            a=2*pi*i/60;tube('Beanie knit rib',[(14.32*cos(a),10.96*sin(a),92.8),(15.02*cos(a),11.53*sin(a),95.9)],.17,'Wine','Head')
        oval('Pom',(0,1.6,104.5),(3.75,3.55,3.7),'Rib','Head')
    else:
        # Continuous double-walled hood from an open face rim to the back seam.
        rows=[]
        for scale,cy,rx,rz in [(1,-9.4,16.6,18.35),(1,-6.9,18.2,20.35),(1,-1,19.0,21.35),(1,5.8,17.9,20.25),(1,11.6,13.8,16.6),(1,15.3,8.2,10),(1,16.4,.20,.2)]:
            rows.append([(rx*cos(i*2*pi/64),cy-.9*sin(i*2*pi/64),82.1+rz*sin(i*2*pi/64)) for i in range(64)])
        n=64;v=[p for row in rows for p in row];inner=[(x*.965,y*.962,82.1+(z-82.1)*.975) for x,y,z in v];N=len(v);fs=[];inds=[]
        for j in range(len(rows)-1):
            for i in range(n):
                a=j*n+i;b=j*n+(i+1)%n;f=(a,b,b+n,a+n);fs+=[f,tuple(k+N for k in reversed(f))];inds += [0,1]
        for i in range(n):
            j=(i+1)%n;fs.append((i,i+N,j+N,j));inds.append(1)
        for ring in (N-n,2*N-n):fs.append(tuple(range(ring,ring+n)));inds.append(0)
        h=object_mesh('Hood • lined shell',v+inner,fs,'Rain','Head');h.data.materials.append(M['Wine'])
        for poly in h.data.polygons:
            poly.material_index=int(all(i>=N for i in poly.vertices) or (any(i>=N for i in poly.vertices) and any(i<N for i in poly.vertices)))
        edge=rows[0]+[rows[0][0]];tube('Hood • binding',edge,.32,'Wine','Head')
        tube('Hood • dorsal seam',[(0,-7.8,102.1),(0,-1,103.55),(0,5.8,102.48),(0,11.6,98.9),(0,15.4,92.2),(0,16.6,82.1)],.17,'Ochre','Head')
def label(text,location,size,bone,mat='Cream'):
    cv=bpy.data.curves.new('Lettering','FONT');cv.body=text;cv.align_x='CENTER';cv.align_y='CENTER';cv.size=size;cv.extrude=.045;cv.bevel_depth=.015
    o=bpy.data.objects.new('Chest • '+text,cv);coll.objects.link(o);o.location=location;o.rotation_euler=(pi/2,0,.25);cv.materials.append(M[mat])
    bpy.ops.object.select_all(action='DESELECT');o.select_set(True);bpy.context.view_layer.objects.active=o;bpy.ops.object.convert(target='MESH')
    # Bake into pattern coordinates for shared rig binding.
    o.data.transform(o.matrix_world);o.location=(0,0,0);o.rotation_euler=(0,0,0);o.parent=rig
    vg=o.vertex_groups.new(name=bone);vg.add(list(range(len(o.data.vertices))),1,'REPLACE');o.modifiers.new('FK skin','ARMATURE').object=rig
def garment(look):
    group('03 • Wardrobe')
    main={'tracksuit':'Wine','presenter':'Wine','sports-day':'Cream','cricket':'Ivory','monsoon':'Rain','camp':'Plaid'}[look]
    long=look in ('presenter','cricket','monsoon','camp')
    pants={'tracksuit':'Wine','presenter':'Coal','sports-day':'Wine','cricket':'Ivory','monsoon':'Wine','camp':'Olive'}[look]
    low=34 if look in ('presenter','monsoon','camp') else 36.8
    pf=[(low,11.4,8.5,0,.25),(low+.7,12.35,9.05,0,.25),(40.5,12.7,9.4,0,.18),(46,13.1,9.65,0,.05),(53,13.4,9.0,0,.08),(58.5,13.15,8.2,0,.05),(61.7,10.6,6.4,0,.03),(63.1,6.1,4.85,0,0)]
    body=lathe('Torso • '+look,pf,main,'Chest')
    # Vertical blend bands support bending and keep the hem over the hips.
    body.vertex_groups.clear()
    gs={k:body.vertex_groups.new(name=k) for k in ['Hips','Spine','Chest']}
    for v in body.data.vertices:
        z=v.co.z;t=max(0,min(2,(z-39)/8.5));i=min(1,int(t));keys=list(gs);gs[keys[i]].add([v.index],1-t+i,'REPLACE');gs[keys[i+1]].add([v.index],t-i,'REPLACE')
    def bib(name,coords,mat):
        # Tessellate the cloth panel on the actual chest contour so its centre
        # stays above the jacket between control points as well as at the edges.
        from mathutils.geometry import tessellate_polygon
        outline=[V((x,z,0)) for x,_,z in coords]
        faces=[];verts=[];seen={};edges={}
        depth=.76 if 'tie' in name else .50 if 'collar' in name.lower() and 'Inner' not in name else .32
        def point(x,z):
            key=(round(x,5),round(z,5))
            if key in seen:return seen[key]
            a,b=pf[-2:]
            for v1,v2 in zip(pf,pf[1:]):
                if v1[0]<=z<=v2[0]:a,b=v1,v2;break
            t=max(0,min(1,(z-a[0])/(b[0]-a[0])))
            _,rx,ry,cx,cy=[v1+(v2-v1)*t for v1,v2 in zip(a,b)]
            y=cy-ry*sqrt(max(.01,1-((x-cx)/rx)**2))-depth
            seen[key]=len(verts);verts.append((x,y,z));return seen[key]
        def triangle(v):
            faces.append(v)
            for a,b in zip(v,v[1:]+v[:1]):
                e=tuple(sorted((a,b)));edges[e]=edges.get(e,0)+1
        for ia,ib,ic in tessellate_polygon([outline]):
            a,b,c=[outline[i] for i in (ia,ib,ic)]
            def node(i,j):
                v=a+(b-a)*(i/8)+(c-a)*(j/8);return point(v.x,v.y)
            for i in range(8):
                for j in range(8-i):
                    triangle((node(i,j),node(i+1,j),node(i,j+1)))
                    if i+j<7:triangle((node(i+1,j),node(i+1,j+1),node(i,j+1)))
        n=len(verts);verts+= [(x,y+.19,z) for x,y,z in verts]
        faces+= [tuple(v+n for v in reversed(tri)) for tri in faces]
        faces+= [(a,b,b+n,a+n) for (a,b),k in edges.items() if k==1]
        return object_mesh(name,verts,faces,mat,'Chest')
    if look in ('tracksuit','monsoon'):
        tube('Zip • brass teeth',[(0,-8.46,low+.7),(0,-9.37,42),(0,-9.62,46),(0,-8.96,53),(0,-8.15,58.6),(0,-6.5,61.7)],.22,'Gold','Spine')
        oval('Zipper slider',(0,-7.6,60),(0.5,.3,.72),'Gold','Chest')
        lathe('Stand collar',[(61.1,6.5,5.2,0,0),(63.6,5.95,4.85,0,0)],main,'Chest')
        if look=='tracksuit':
            lathe('Jacket rib hem',[(36.6,11.9,8.9,0,.23),(38.2,12.36,9.2,0,.23)],'Rib','Hips')
            tube('Upper back • yoke piping',[(-10.1,4.66,59.3),(-6.8,6.72,58.5),(0,8.43,58.1),(6.8,6.72,58.5),(10.1,4.66,59.3)],.18,'Cream','Chest')
            tube('Whistle • cord',[(-4.7,-3.9,63),(-5.6,-7.8,58),(-4.2,-9.35,53),(-2,-10.15,49),(1,-9.6,52),(4.45,-7.5,58),(4.5,-4,63)],.27,'Mocha','Chest')
            stroke('Whistle • chamber',[(-2,-10.3,49),(-2,-10.6,47.8),(-2,-11.6,46.8)],[1.05,1.15,.72],'Gold','Chest')
            tube('Whistle • mouthpiece',[(-2,-11.5,46.9),(-2,-13.0,46.5)],.62,'Gold','Chest')
        else:
            for z in [45,53,58]:
                tube('Toggle cord',[(-2.5,-9.1,z),(-.3,-9.8,z-.35),(2.6,-9.2,z)],.24,'Cream','Spine' if z<52 else 'Chest')
                stroke('Horn toggle',[(-.6,-9.99,z-.5),(.6,-9.99,z+.5)],[.45,.42],'Mocha','Spine' if z<52 else 'Chest')
    if look=='camp':
        bib('Open flannel • ochre jumper',[(-3.5,0,62.9),(-3.05,0,57),(-2.8,0,36),(2.75,0,36),(3.05,0,57),(3.5,0,62.9)],'Ochre')
    if look in ('presenter','sports-day','camp','cricket'):
        inner={'presenter':'Ivory','sports-day':'Blue','camp':'Ochre','cricket':'Wine'}[look]
        bib('Inner collar and shirt',[(-5.7,-4.5,62.8),(-2.9,-6.7,61.6),(0,-9,54.4),(2.9,-6.7,61.6),(5.7,-4.5,62.8),(0,-5.0,63.3)],inner)
        for s in (-1,1):
            bib('Folded collar',[(s*.2,-5.5,62.7),(s*4.6,-4.6,63.2),(s*7.15,-5.5,61.1),(s*2.65,-7.75,59.2)],'Ivory' if look=='presenter' else inner)
        if look=='sports-day':
            for zoff,col,r in [(0,'Wine',.53),(-1.05,'Ochre',.28)]:
                tube('Varsity V trim',[(-5.4,-5.55,62+zoff),(-2.9,-7.87,57.5+zoff),(0,-9.15,54.4+zoff),(2.9,-7.87,57.5+zoff),(5.4,-5.55,62+zoff)],r,col,'Chest')
            loop('Varsity hem',12.32,9.12,38.1,0,.23,.50,'Wine','Hips')
            tube('Sports whistle lanyard',[(-4.2,-4.6,62.4),(-3,-9,54.6),(0,-9.84,48.7),(3,-9,54.6),(4.2,-4.6,62.4)],.2,'Mocha','Chest')
            oval('Coach whistle',(0,-10.13,47.8),(.95,.65,1.5),'Gold','Chest')
        if look=='presenter':
            for s in (-1,1):
                bib('Blazer • notch lapel',[(s*5,-4.9,62.7),(s*8.7,-5.9,60),(s*6.8,-7.4,58.4),(s*7.8,-7.3,58.2),(s*.7,-9.65,49.7)],'Rib')
            bib('Champagne tie',[(-1,-6.2,62),(1,-6.2,62),(.6,-7.1,60.2),(1.35,-8.8,56.2),(0,-9.12,54.9),(-1.35,-8.8,56.2),(-.6,-7.1,60.2)],'Ochre')
        if look in ('presenter','camp'):
            for z in (41,46,51):
                oval('Coat button',(.8,-9.65,z),(.48,.22,.48),'Gold' if look=='presenter' else 'Mocha','Spine',n=14,steps=8)
    if look in ('presenter','monsoon','camp'):
        for side in (-1,1):
            pts=[(side*x,y,z) for x,y,z in [(5.5,-8.77,41.7),(7.5,-7.92,42.1),(9.0,-6.91,42.4)]]
            tube('Pocket welt',pts,.30,'Rib' if look=='presenter' else 'Ochre' if look=='monsoon' else 'Leather','Hips')
        if look=='presenter':
            tube('Blazer • rear vent',[(0,9.63,41.7),(0,9.48,38.2),(0,9.25,35.2)],.15,'Rib','Hips')
    if look=='sports-day':
        for side in (-1,1):
            for lane in (3.5,7.7):
                points=[]
                for i in range(19):
                    z=40+14*i/18;x=side*(lane+.28*sin(i*.87));ry=9.62 if z<51 else 9.22
                    y=.05-ry*sqrt(1-(x/13.1)**2)-.13
                    points.append((x,y,z))
                tube('Cable-knit strand',points,.14,'Cream','Spine')
    label('RG',(6.38,-7.88,55.4),2.45,'Chest','Wine' if look in ('cricket','sports-day','monsoon') else 'Cream')
    lathe('Seat • full trouser yoke',[(29.4,3.6,3.4,0,1.15),(30.5,7.4,6.85,0,1.28),(32.5,10.8,8.45,0,1.25),(34.2,12.1,9.3,0,1.15),(36.4,12.5,9.25,0,.9),(38.5,11.6,8.35,0,.5),(40.0,10.3,7.8,0,.4)],pants,'Hips')
    for s,k in [(-1,'R'),(1,'L')]:
        upper='UpperArm.'+k;fore='Forearm.'+k;hand='Hand.'+k
        shoulder,elbow,_=B[upper];wrist=B[fore][1];palm=B[hand][1]
        sc='Blue' if look=='sports-day' else main
        oval('Sleeve cap.'+k,shoulder,(4.45,4.38,4.05),sc,upper)
        limb('Arm & sleeve.'+k,shoulder,elbow,wrist,[4.5,4.35,3.7,3.4,3.15],sc,upper,fore,0,.44 if look=='sports-day' else 1)
        if look=='sports-day':limb('Exposed forearm.'+k,shoulder,elbow,wrist,[3.85,3.7,3.45,3.1,2.8],'Skin',upper,fore,.42,1)
        else:limb('Cuff.'+k,shoulder,elbow,wrist,[4.6,4.4,3.81,3.55,3.28], 'Rib' if look=='tracksuit' else sc,upper,fore,.90,1)
        if look=='tracksuit':
            for bone,a,b in [(upper,shoulder,elbow),(fore,elbow,wrist)]:
                pts=[V(a).lerp(V(b),i/3)+V((s*2.6,-2.65,0)) for i in range(4)]
                tube('Sleeve piping.'+k,pts,.24,'Cream',bone)
        # Soft rounded mitt with separate thumb and four rounded finger lobes.
        direction=(V(palm)-V(wrist)).normalized();hc=V(wrist)+direction*3.15
        oval('Palm.'+k,hc,(3.85,2.87,4.12),'Skin',hand)
        for f in range(4):
            px=hc+V(((f-1.5)*1.4,-.20,0))+direction*(2.35+(.7 if f in (1,2) else .10))
            oval('Finger %d.'%f+k,px,(1.07,1.70,2.18),'Skin',hand,n=18,steps=12)
        oval('Thumb.'+k,hc+V((-s*2.8,-1.01,.05)),(1.62,1.65,2.16),'Skin',hand,Quaternion((0,1,0),s*.45),20,12)
        thigh='Thigh.'+k;shin='Shin.'+k;foot='Foot.'+k
        hip,knee,_=B[thigh];ankle=B[shin][1];cx=ankle[0]
        if not long:limb('Leg.'+k,hip,knee,ankle,[5.35,4.93,4.05,3.6,2.65],pants if long else 'Skin',thigh,shin)
        if long:limb('Trouser leg.'+k,hip,knee,ankle,[5.9,5.4,4.75,4.6,3.72],pants,thigh,shin,0,.96)
        else:
            limb('Shorts.'+k,hip,knee,ankle,[6.3,6.02,5.45,4.6,3.5],pants,thigh,shin,0,.40)
            limb('Shorts edging.'+k,hip,knee,ankle,[6.34,6.08,5.55,4.6,3.5],'Cream',thigh,shin,.374,.40)
            for lowt,hit,col in [(.71,1,'Ivory'),(.74,.76,'Wine'),(.79,.81,'Wine')]:
                limb('Crew sock.'+k,hip,knee,ankle,[5.7,5.1,4.45,3.95,3.23],col,thigh,shin,lowt,hit)
        boot=look in ('camp','monsoon');formal=look=='presenter'
        shoe='Leather' if look in ('camp','presenter') else 'Wine' if look!='cricket' else 'Ivory'
        lathe('Outsole.'+k,[(.03,4.34,6.52,cx,-2.22),(.5,4.70,7.1,cx,-2.30),(1.56,4.79,7.15,cx,-2.35),(1.94,4.62,7.02,cx,-2.35)],'Sole' if boot or formal else 'Cream',foot)
        lathe('Footwear.'+k,[(1.5,4.57,7,cx,-2.32),(2.7,4.63,7.03,cx,-2.27),(4.15,4.34,6.7,cx,-2.1),(5.35,3.95,5.64,cx,-1.60),(6.7,3.58,4.15,cx,-.4),(9.4 if boot else 7.65,3.51,3.7,cx,.1)],shoe,foot)
        if boot:
            lathe('Boot shaft.'+k,[(6.3,3.55,3.8,cx,.1),(9.6,3.64,3.8,cx,.1),(13.4,3.65,3.85,cx,.15)],shoe,shin)
            loop('Boot topline.'+k,3.67,3.85,13.4,cx,.15,.22,'Cream' if look=='monsoon' else 'Sole',shin)
        if not formal and look!='monsoon':
            for j in range(3):
                y=-7.6+j*1.05;z=4.58+j*.65
                tube('Lace.'+k,[(cx-2.,y+.45,z-.10),(cx,y-.12,z+.35),(cx+2.,y+.45,z-.1)],.235,'Cream',foot)
        else:tube('Vamp seam.'+k,[(cx-3.2,-5.25,4.52),(cx,-6.08,5.02),(cx+3.2,-5.25,4.52)],.18,'Gold' if formal else 'Rib',foot)
def bind_garment_trim():
    for ob in bpy.data.collections['03 • Wardrobe'].objects:
        if ob.type!='MESH' or len(ob.vertex_groups)!=1:continue
        if ob.vertex_groups[0].name not in ('Chest','Spine','Hips') or ob.name.startswith('Seat'):continue
        ob.vertex_groups.clear()
        gs=[ob.vertex_groups.new(name=k) for k in ('Hips','Spine','Chest')]
        for v in ob.data.vertices:
            t=max(0,min(2,(v.co.z-39)/8.5));i=min(1,int(t))
            gs[i].add([v.index],1-t+i,'REPLACE');gs[i+1].add([v.index],t-i,'REPLACE')
def props(look):
    group('05 • Detachable props')
    hand='Hand.L'
    if look=='presenter':
        stroke('Pointer • shaft',[(25.6,-5.3,35.2),(30,-6.5,44.4),(37.5,-8.7,60)],[.49,.31,.19],'Gold',hand)
        stroke('Pointer • wood grip',[(25.5,-5.28,35.1),(27.5,-5.9,39.2)],[.56,.46],'Leather',hand)
    if look=='sports-day':
        oval('Stopwatch • case',(26,-6.65,31.6),(2.56,.76,2.56),'Gold',hand)
        oval('Stopwatch • dial',(26,-7.35,31.6),(2.18,.16,2.18),'Ivory',hand)
        for i in range(12):
            a=i*2*pi/12;tube('Dial index',[(26+1.75*sin(a),-7.52,31.6+1.75*cos(a)),(26+2*sin(a),-7.53,31.6+2*cos(a))],.078,'Mocha',hand)
        tube('Stopwatch • hand',[(26,-7.59,31.6),(26.91,-7.59,33.02)],.104,'Mocha',hand)
        tube('Stopwatch • bow',[(25.1,-6.55,33.8),(25,-6.6,35.1),(26,-6.6,35.7),(27,-6.6,35.1),(26.9,-6.55,33.8)],.18,'Gold',hand)
    if look=='cricket':
        oval('Practice ball',(26,-6.4,31.6),(3.05,3.05,3.05),'Ball',hand)
        for d in [-.25,.25]:
            pts=[(26+d,-6.4+3.05*cos(t*pi/18),31.6+3.05*sin(t*pi/18)) for t in range(37)]
            tube('Cricket seam',pts,.11,'Cream',hand)
    if look=='camp':
        tube('Lantern • bail',[(23,-4,29),(23,-4,33),(24.4,-4,35.5),(26.1,-4,35.75),(28.9,-4,33.4),(29,-4,29)],.34,'Gold',hand)
        oval('Lantern • lamp',(26,-4,25.9),(2.8,2.55,4.1),'Warm',hand)
        for z in [21.5,29.9]:
            lathe('Lantern cap',[(z-.4,3.32,2.94,26,-4),(z,3.5,3.1,26,-4),(z+.65,2.9,2.65,26,-4)],'Gold',hand)
        for i in range(4):
            x=26+2.92*cos(pi*i/2);y=-4+2.66*sin(pi*i/2)
            tube('Lantern • guard',[(x,y,21.7),(x,y,29.8)],.17,'Gold',hand)
def studio():
    group('06 • Studio')
    def sceneob(name,data,loc):
        o=bpy.data.objects.new(name,data);coll.objects.link(o);o.location=loc;return o
    target=V((0,0,.221))
    cam=sceneob('Camera • portrait',bpy.data.cameras.new('Portrait orthographic'),(.255,-1.52,.345))
    cam.rotation_euler=(target-cam.location).to_track_quat('-Z','Y').to_euler();cam.data.type='ORTHO';cam.data.ortho_scale=.53;cam.data.clip_start=.005
    bpy.context.scene.camera=cam
    for name,pos,energy,size in [('Softbox • key',(-.59,-.68,.90),17,.57),('Bounce • fill',(.58,-.37,.58),7,.65),('Edge • overhead',(.25,.52,.74),12,.45)]:
        light=bpy.data.lights.new(name,'AREA');light.energy=energy;light.shape='DISK';light.size=size
        ob=sceneob(name,light,pos);ob.rotation_euler=(target-ob.location).to_track_quat('-Z','Y').to_euler()
    scene=bpy.context.scene;scene.render.engine='CYCLES';scene.cycles.samples=128;scene.cycles.max_bounces=4;scene.cycles.sample_clamp_indirect=2;scene.cycles.use_denoising=False;scene.world.color=(.16,.16,.16);scene.render.film_transparent=True
    scene.render.resolution_x=720;scene.render.resolution_y=840;scene.render.resolution_percentage=100;scene.render.fps=24;scene.frame_end=48
    scene.view_settings.view_transform='AgX'
    for screen in bpy.data.screens:
        for ar in screen.areas:
            if ar.type=='VIEW_3D':
                sp=ar.spaces.active;sp.overlay.show_overlays=False;sp.clip_start=.001;sp.region_3d.view_distance=.83;sp.region_3d.view_location=target
                sp.region_3d.view_rotation=cam.rotation_euler.to_quaternion();sp.region_3d.view_perspective='ORTHO';sp.shading.color_type='MATERIAL';sp.shading.light='STUDIO';sp.shading.show_shadows=True
def animation():
    b=rig.pose.bones['Hand.R'];b.rotation_mode='XYZ'
    for f,ang in [(1,0),(7,-12),(15,15),(23,-13),(31,11),(40,-5),(48,0)]:
        b.rotation_euler.y=0;b.rotation_euler.z=math.radians(ang)
        b.keyframe_insert(data_path='rotation_euler',index=2,frame=f,group='Right wrist')
    rig.animation_data.action.name='HELLO • right wrist only'
    bpy.context.scene.frame_set(1)
def build(look):
    global M
    bpy.ops.wm.read_factory_settings(use_empty=True);bpy.context.scene.world=bpy.data.worlds.new('Soft neutral ambient')
    bpy.context.preferences.filepaths.save_version=0
    M=palette();group('01 • Skeleton');skeleton();face();garment(look);bind_garment_trim();hat(look);props(look);sculpt.finish(look,rig);animation();studio()
    bpy.context.scene.unit_settings.system='METRIC';bpy.context.scene.unit_settings.length_unit='CENTIMETERS'
    notes=bpy.data.texts.new('START HERE');notes.write('PT Sir / '+look+'\n40 cm bare crown. Camera faces +Y. Press Space to preview the wrist wave.\nChoose PT Sir | FK controls in collection 01. In Pose Mode, use local rotation on the named joints. Use mesh shape keys on Eye.R and Eye.L for blinking.\nFrame 1 is the authored greeting stance. To create a new action, retain a fake user on HELLO before unlinking it.\nProps and headwear are independent collections. Guide and validation records accompany this file.\n')
    bpy.ops.object.select_all(action='DESELECT');rig.select_set(True);bpy.context.view_layer.objects.active=rig
    bpy.ops.wm.save_as_mainfile(filepath=str(BASE/'models'/('pt-sir-'+look+'.blend')),compress=True)
if __name__=='__main__':
    for look in (sys.argv[sys.argv.index('--')+1:] if '--' in sys.argv else LOOKS):
        if look not in LOOKS:raise ValueError(look)
        build(look)
