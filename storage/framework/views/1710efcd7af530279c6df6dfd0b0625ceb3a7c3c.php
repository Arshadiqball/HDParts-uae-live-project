<style>
    .top-bar{
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }
    textarea.form-control {
                    height: auto !important;
                    min-height: 70px;
                }
    .text-muted {
        color: #181722 !important;
        font-size: 12px;
    }
    .uploaded-prev-imd{
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            align-items: center;
            margin: 10px 0px;
    }
    .del-product-img{
        margin-left: 5px;
            color: #fa1b28;
            font-size: 14px;
            font-weight: 600;
    }
    .del-product-img:hover{
        color: #ff3743;
    }
    .select2-container .select2-selection--multiple{
        min-height: 44px;
    }
    #product-single-variant legend{
        font-size: 15px;
        color: #000;
        font-weight: 600;
        margin-bottom: 5px;
    }
    #product-single-variant hr{
        display: none;
    }
    .select-category-form-group .parsley-required{
        position: absolute;
        bottom: -20px
    }

    .default_attribute_id{
        width: auto;
        margin-right: 5px;
    }
    /*.cropper-bg{*/
    /*    background-image: none !important;*/
    /*    background-color: #eee !important;*/
    /*}*/
    /*.cropper-modal{*/
    /*    background-color: #fff !important;*/
    /*    opacity: 1 !important;*/
    /*}*/
    /*.cropper-wrap-box, .cropper-canvas, .cropper-drag-box, .cropper-crop-box, .cropper-modal, .cropper-view-box{*/
    /*    background-color: #fff !important;*/
    /*    background: #fff !important;*/
    /*    opacity: 1 !important;*/
    /*}*/

    .image-preview-wrapper {
        width: 50px;
        height: 50px;
        overflow: hidden;
        display: inline-block;
        margin-bottom: 5px;
    }

    .image-preview {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Ensures the image is cropped correctly without distortion */
    }


</style>
<style>

    /* Create a custom checkbox */
    .checkmark {
        position: absolute;
        top: 0;
        left: 30px;
        height: 25px;
        width: 25px;
        background-color: #eee;
    }

    /* On mouse-over, add a grey background color */
    .container:hover input ~ .checkmark {
        background-color: #ccc;
    }

    /* When the checkbox is checked, add a blue background */
    .container input:checked ~ .checkmark {
        background-color: #FFC087;
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    /* Show the checkmark when checked */
    .container input:checked ~ .checkmark:after {
        display: block;
    }

    /* Style the checkmark/indicator */
    .container .checkmark:after {
        left: 9px;
        top: 5px;
        width: 5px;
        height: 10px;
        border: solid #000;
        border-width: 0 2.5px 2.5px 0;
        -webkit-transform: rotate(45deg);
        -ms-transform: rotate(45deg);
        transform: rotate(45deg);
    }

        #galleryImages, #cropper{
          width: 100%;
          float: left;
        }
        canvas{
          max-width: 100%;
          display: inline-block;
        }
        #cropperImg{
          /*max-width: 0;
          max-height: 0;*/
        }
        #cropImageBtn, .cropImageBtn{
          display: none;
        }
        #cropperImg img{
          width: 100%;
        }
        .img-preview{
          float: left;
        }
        .singleImageCanvasContainer{
          max-width: 23%;
          display: inline-block;
          position: relative;
          margin: 2px;
        }
        .singleImageCanvasCloseBtn{
          position: absolute;
          top: 5px;
          right: 5px;
        }

        .singleImageCanvasCloseBtn{
                width: 30px;
            height: 30px;
            background: red;
            color: #fff;
            padding: 2px;
            border-radius: 5px;
            outline: 0;
            border: 0;
            font-size: 18px;
        }
        .cropImageBtn{
            color: #fff !important;
            width: 70px;
            background: linear-gradient(180deg, #2C93FA 0%, #2C93FA 100%);
            box-shadow: 0px 10px 10px rgba(195, 23, 24, 0.2);
            border: 0px solid #fff !important;
            text-shadow: none;
            font-size: 14px;
            font-weight: normal;
            white-space: normal;
            word-wrap: break-word;
            transition: .2s ease-out;
            touch-action: manipulation;
            cursor: pointer;
            background-color: #e9ecef;
            box-shadow: 0px 5px 20px 0 rgba(0, 0, 0, 0.1);
            will-change: opacity, transform;
            transition: all 0.3s ease-out;
            -webkit-transition: all 0.3s ease-out;
            padding: 10px 14px;
            margin-top: 5px;
            border-radius: 5px;
        }
</style>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/styles.blade.php ENDPATH**/ ?>