jQuery(document).ready(function ($) {
    $('.menu-btn').click(function () {
        $status = $(this).attr('status');
        if ($status == 0) {
            $('.menu ul li').slideDown();
            $(this).attr('status', 1);
        } else {
            $('.menu ul li').slideUp();
            $(this).attr('status', 0);
        }
    });

    $('.panel-hotel.rslides').responsiveSlides();

    $('.rslides.hotel-single').responsiveSlides({
        nav: true,
        prevText: "<i class=\"fas fa-chevron-left\"></i>",
        nextText: "<i class=\"fas fa-chevron-right\"></i>"
    });

    $('.province').change(function () {
        $this = $(this);
        $province = $this.val();
        $('form[name=cityForm] select').attr('disabled', 'disabled');
        $.ajax({
            url: base_url + 'ajax.php',
            type: 'post',
            data: {
                type: 'selection',
                province: $province
            },
            dataType: 'html',
            success: function (response) {
                $('.district').html(response);
                $('form[name=cityForm] select').prop("disabled", false);
            },
            error: function () {

            }
        });
    });

    $('.province2').change(function () {
        $this = $(this);
        $province = $this.val();
        $('.district2').attr('disabled', 'disabled');
        $.ajax({
            url: 'http://localhost/afra/ajax.php',
            type: 'post',
            data: {
                type: 'admin_cities',
                province: $province
            },
            dataType: 'html',
            success: function (response) {
                $('.district2').html(response);
                $('.district2').prop("disabled", false);
            },
            error: function () {

            }
        });
    });

    $('.main-carousel').flickity({
        // options
        cellAlign: 'right',
        contain: true
    });

    $('.like-post').on('click',function(event){
        event.preventDefault();
        $this = $(this);
        $this.css('display','none');
        $id = $this.attr('id');
        $status = $this.attr('status');
        if($status == 0){
            $this.attr('status',1);
            $.ajax({
                url:base_url + 'ajax.php',
                data:{
                    type:'likes',
                    id:$id
                },
                dataType:'json',
                type: 'post',
                success:function(response){
                    $this.find('span').text(response.count);
                    $this.fadeIn();
                },
                error:function () {

                }
            });
        }else{
            $this.fadeIn();
            alert('شما قبلا این پست را لایک کرده اید!');
        }
    });

});