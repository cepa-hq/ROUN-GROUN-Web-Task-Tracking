"""Render a full revolution of the master with a moving camera, retaining its native file."""
from pathlib import Path
import bpy,math,tempfile,subprocess
from mathutils import Vector
root=Path(__file__).resolve().parents[1]
bpy.ops.wm.open_mainfile(filepath=str(root/'models/pt-sir-tracksuit.blend'))
s=bpy.context.scene
s.render.resolution_x=480;s.render.resolution_y=540;s.render.resolution_percentage=100
s.cycles.samples=28;s.render.film_transparent=False
target=Vector((0,0,.22))
with tempfile.TemporaryDirectory() as folder:
    for i in range(96):
        r=i*2*math.pi/96;cam=s.camera;cam.location=(1.4*math.sin(r),-1.4*math.cos(r),.275)
        cam.rotation_euler=(target-cam.location).to_track_quat('-Z','Y').to_euler()
        s.render.filepath=str(Path(folder)/f'{i:03}.png');bpy.ops.render.render(write_still=True)
    subprocess.run(['ffmpeg','-y','-loglevel','error','-framerate','16','-i',folder+'/%03d.png','-c:v','libx264','-crf','20','-pix_fmt','yuv420p','-movflags','+faststart',str(root/'review/master-turntable.mp4')],check=True)
