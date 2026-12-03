"""Blender Cycles product render: transparent laptop plate and screen registration.
Run: blender -b -t 4 -P tools/odonto-blender/render_laptop.py
All geometry is original; no external textures or paid assets.
"""
import bpy, math, json, os
from mathutils import Vector, Matrix
from bpy_extras.object_utils import world_to_camera_view

bpy.ops.object.select_all(action='SELECT')
bpy.ops.object.delete(use_global=False)
scene=bpy.context.scene
scene.render.engine='CYCLES'
scene.cycles.samples=48
scene.cycles.use_denoising=True
scene.render.resolution_x=1200
scene.render.resolution_y=960
scene.render.resolution_percentage=100
scene.render.film_transparent=True
scene.render.image_settings.file_format='PNG'
scene.render.image_settings.color_mode='RGBA'
scene.render.image_settings.color_depth='8'
scene.view_settings.view_transform='AgX' if 'AgX' in {i.name for i in bpy.types.ColorManagedViewSettings.bl_rna.properties['view_transform'].enum_items} else 'Filmic'
# A neutral studio environment, with large reflected softboxes.
scene.world.color=(.22,.22,.22)

def mat(name, rgb, metal=0., rough=.35, coat=0.):
    m=bpy.data.materials.new(name); m.diffuse_color=(*rgb,1); m.use_nodes=True
    p=m.node_tree.nodes.get('Principled BSDF')
    p.inputs['Base Color'].default_value=(*rgb,1)
    p.inputs['Metallic'].default_value=metal
    p.inputs['Roughness'].default_value=rough
    if 'Coat Weight' in p.inputs: p.inputs['Coat Weight'].default_value=coat
    return m
silver=mat('Bead-blasted aluminum',(.42,.48,.49),.83,.27)
edge=mat('Polished aluminum edges',(.64,.69,.69),.92,.20)
dark=mat('Graphite anodized hinge',(.035,.043,.043),.68,.25)
keys=mat('Graphite polymer keys',(.019,.025,.026),.12,.37)
track=mat('Etched glass trackpad',(.38,.43,.43),.44,.30,.2)
bezel=mat('Dark glass bezel',(.008,.012,.013),.2,.16,.35)
display=mat('Display plate',(.025,.035,.034),.12,.22)
rubber=mat('Black rubber feet',(.013,.016,.016),0,.7)
white=mat('Key legends',(.68,.73,.72),.0,.55)
camera_glass=mat('Webcam lens',(.018,.038,.06),.45,.1,.55)

def cube(name, loc, dims, material, bevel=.02, basis=None):
    bpy.ops.mesh.primitive_cube_add(size=1,location=loc)
    o=bpy.context.object;o.name=name
    o.dimensions=dims
    bpy.ops.object.transform_apply(location=False,rotation=False,scale=True)
    if basis is not None:o.rotation_euler=basis.to_euler()
    o.data.materials.append(material)
    if bevel:
        mod=o.modifiers.new('Precision radius','BEVEL');mod.width=bevel;mod.segments=4
        mod.affect='EDGES'
        mod=o.modifiers.new('Weighted surface normals','WEIGHTED_NORMAL')
    return o
def cyl(name, loc, rad, depth, material, rotation=(0,0,0)):
    bpy.ops.mesh.primitive_cylinder_add(vertices=48,radius=rad,depth=depth,location=loc,rotation=rotation)
    o=bpy.context.object;o.name=name;o.data.materials.append(material)
    for p in o.data.polygons:p.use_smooth=True
    return o

# Machined chassis, a true three-dimensional keyboard and engraved deck.
cube('Lower chassis', (0,0,.10),(4.16,2.68,.16),silver,.075)
cube('Upper deck',(0,0,.19),(4.16,2.68,.055),edge,.045)
cube('Keyboard inset',(0,.30,.225),(3.48,1.27,.018),dark,.055)
cube('Trackpad recess',(0,-.77,.223),(1.55,.78,.013),dark,.045)
cube('Trackpad',(0,-.77,.231),(1.51,.74,.018),track,.041)
# Each key is a separate beveled object with true spacing.
rows=[
 [1]*14,
 [1.45]+[1]*12+[1.55],
 [1.7]+[1]*11+[2.3],
 [2.1]+[1]*10+[2.9],
 [1.3,1.1,1.1,5.0,1.1,1.1,1.25,1.1,1.05]
]
for ri,row in enumerate(rows):
    total=sum(row); unit=3.29/total; x=-1.645
    for j,w in enumerate(row):
        width=unit*w
        cube('Key_%d_%02d'%(ri,j),(x+width/2,.75-ri*.225,.249),(max(.07,width-.028),.194,.034),keys,.022)
        # Understated laser marking (physically present, not misleading text).
        if ri<4 and width>.12:
            cube('Legend_%d_%02d'%(ri,j),(x+width/2-.032,.79-ri*.225,.268),(.046,.009,.0018),white,.0015)
        x+=width
# Function row, speaker perforations, hinges and rubber feet.
for j in range(14):
    cube('Function_%02d'%j,(-1.54+j*.237,.96,.245),(.2,.118,.025),keys,.016)
for side in [-1,1]:
    for j in range(11):
        for k in range(3):
            cyl('Speaker opening',(side*(1.82+k*.05),.83-j*.095,.226),.012,.005,dark)
    cube('Rubber foot',(side*1.61,-.9,.02),(.50,.12,.028),rubber,.012)
    cube('Rubber foot rear',(side*1.61,.90,.02),(.50,.12,.028),rubber,.012)
    cyl('Hinge', (side*1.4,1.13,.25),.09,.58,dark,(0,math.pi/2,0))
    # ports are modeled as dark recesses on left and right side walls.
    for j in range(2):
        cube('USB-C recess',(side*2.077,-.39+j*.38,.10),(.008,.22,.055),dark,.012)

# Display with a single, correctly registered plane. No image warping.
theta=math.radians(9)
u=Vector((1,0,0)); v=Vector((0,math.sin(theta),math.cos(theta)))
n=u.cross(v).normalized()
basis=Matrix((u,v,n)).transposed()
bottom=Vector((0,1.10,.27)); center=bottom+v*1.30
cube('Display aluminum enclosure',center,(4.15,2.60,.095),silver,.065,basis)
cube('Front glass',center+n*.049,(4.08,2.53,.022),bezel,.052,basis)
screen_center=center+n*.063-v*.006
w,h=3.87,2.35
cube('Replaceable display rectangle',screen_center,(w,h,.006),display,.002,basis)
cyl('Webcam dot',center+v*1.216+n*.064,.025,.006,camera_glass,basis.to_euler())
# Pixel registration of the display's four corners for HTML/CSS compositing.
corners=[screen_center-u*w/2+v*h/2+n*.005,screen_center+u*w/2+v*h/2+n*.005,screen_center+u*w/2-v*h/2+n*.005,screen_center-u*w/2-v*h/2+n*.005]

def aim(obj, target):obj.rotation_euler=(Vector(target)-obj.location).to_track_quat('-Z','Y').to_euler()
def softbox(name,loc,power,size,color,target):
    data=bpy.data.lights.new(name,'AREA');data.energy=power;data.shape='DISK';data.size=size;data.color=color
    o=bpy.data.objects.new(name,data);scene.collection.objects.link(o);o.location=loc;aim(o,target);return o
softbox('Large key',(-3.5,-4.5,7.0),850,5,(.97,1.,.99),(0,0,1.0))
softbox('Fill',(4.5,-2.2,5.1),600,4,(.91,.99,1.),(0,.2,.8))
softbox('Rim',(0,4.4,6),1050,4,(.87,1.,.92),(0,.8,1.0))
softbox('Front reflection',(0,-6,2.7),230,3,(1.,.99,.96),(0,0,1.0))
cam=bpy.data.cameras.new('Product camera')
camera=bpy.data.objects.new('Product camera',cam);scene.collection.objects.link(camera)
camera.location=(0,-10.0,4.35);aim(camera,(0,.3,1.33));cam.type='ORTHO';cam.ortho_scale=5.55
scene.camera=camera
bpy.context.view_layer.update()
out=os.environ.get('ODONTO_RENDER_DIR',os.path.abspath('render-output'))
os.makedirs(out,exist_ok=True)
quad=[]
for p in corners:
    q=world_to_camera_view(scene,camera,p)
    quad.append([round(q.x,8),round(1-q.y,8)])
with open(os.path.join(out,'screen-quad.json'),'w') as f:
    json.dump({'width':1200,'height':960,'corners_normalized':quad,'order':['top-left','top-right','bottom-right','bottom-left']},f,indent=2)
scene.render.filepath=os.path.join(out,'laptop-plate.png')
bpy.ops.wm.save_as_mainfile(filepath=os.path.join(out,'laptop.blend'))
bpy.ops.render.render(write_still=True)
print('ODONTO_RENDER_COMPLETE',flush=True)
