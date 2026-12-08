export default (images = []) => ({
    index: 0,
    images: images,
    changeImage(direction){
        if(direction === 'left'){
            this.index = (this.index - 1 + this.images.length) % this.images.length;
        } else {
            this.index = (this.index + 1) % this.images.length;
        }
        this.$refs.highlight.src = this.$refs[`image${this.index}`].src;
    },
    showImage(url){
        this.$refs.highlight.src = url
    }    
})