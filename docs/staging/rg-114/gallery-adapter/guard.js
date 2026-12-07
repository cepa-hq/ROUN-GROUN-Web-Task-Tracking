if((function(ctx,images){try{
 if(ctx.is_grid_layout||!Array.isArray(images)||images.length<2||!ctx._item[0].closest('.rgps-gallery-shell'))return false;
 const wrapper=ctx._slider.find('.swiper-wrapper').get(0),rail=ctx._thumbnail.find('.swiper-wrapper').get(0);
 if(!wrapper||!rail)return false;
 const frames=Array.from(wrapper.children).filter(el=>el.matches('.rtwpvg-gallery-image:not(.swiper-slide-duplicate)'));
 const thumbs=Array.from(rail.children).filter(el=>el.matches('.rtwpvg-thumbnail-image:not(.swiper-slide-duplicate)'));
 if(frames.length!==images.length||thumbs.length!==images.length)return false;
 const equal=(el,data,attrs)=>!!el&&attrs.every(pair=>String(el.getAttribute(pair[0])||'')===String(data[pair[1]]==null?'':data[pair[1]]));
 const attrs=[['src','src'],['alt','alt'],['title','title'],['data-caption','caption'],['data-src','full_src'],['data-large_image','full_src'],['data-large_image_width','full_src_w'],['data-large_image_height','full_src_h'],['srcset','srcset'],['sizes','sizes'],['width','src_w'],['height','src_h']];
 const small=[['src','gallery_thumbnail_src'],['alt','alt'],['title','title'],['width','gallery_thumbnail_src_w'],['height','gallery_thumbnail_src_h']];
 return images.every((data,index)=>data&&data.src&&!data.rtwpvg_video_link&&!data.extra_params&&!frames[index].querySelector('video,iframe')&&equal(frames[index].querySelector('.rtwpvg-single-image-container img'),data,attrs)&&equal(thumbs[index].querySelector('img'),data,small));
}catch(ignore){return false;}})(this,__RG_IMAGES__)){
 if(this.swiperSlider&&typeof this.swiperSlider.slideTo==='function')this.swiperSlider.slideTo(0,0);
 this.init();this.imagesLoaded();this.hasVideo();this.removeLoading();return;
}