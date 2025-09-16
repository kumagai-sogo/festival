// ローディングアニメーション制御
$(window).on('load', function() {
    // ローディングアニメーションの時間（ミリ秒）
    const loadingDuration = 2000; // 2秒
    
    setTimeout(function() {
        $('#loading').addClass('aniend');
        $('#wrap').addClass('aniend');
    }, loadingDuration);
});

$(function(){
    $('.mv_cars').slick({
        // arrows: false,
        // autoplay: true,
        // adaptiveHeight: true,
        // centerMode: true,
        // centerPadding: "10%",
        // dots: true,
        autoplay: true, // 自動でスクロール
        autoplaySpeed: 0, // 自動再生のスライド切り替えまでの時間を設定
        speed: 4000, // スライドが流れる速度を設定
        cssEase: "linear", // スライドの流れ方を等速に設定
        slidesToShow: 1.3, // 表示するスライドの数
        swipe: false, // 操作による切り替えはさせない
        arrows: false, // 矢印非表示
        pauseOnFocus: false, // スライダーをフォーカスした時にスライドを停止させるか
        pauseOnHover: false, // スライダーにマウスホバーした時にスライドを停止させるか
    });
});

//ハンバーガーボタン
$(function() {
    $('.menu_btn').click(function () {
        $('body').toggleClass('open');
    });
    $('a').click(function () {
        $('body').removeClass('open');
    });
  });


//タブ
$('.commuter_teb li').click(function () {
    // activeクラスの付与と削除
    $(this).addClass('active');
    $(this).siblings('li').removeClass('active');

    // 表示部分
    if ($('.commuter_pass_btn').hasClass('active')) {
        // すでにactiveクラスが付いている場合は、削除
        $('.commuter_teb_content').hide();
        $('.commuter_pass_content').fadeIn();
    }
    if ($('.commuter_1year_btn').hasClass('active')) {
        // すでにactiveクラスが付いている場合は、削除
        $('.commuter_teb_content').hide();
        $('.commuter_1year_content').fadeIn();
    }

});


//   アコーディオン
$(function() {
  $('.sitemap_nav li a').click(function () {
      $(this).next().slideToggle();
      $(this).toggleClass('active');
  });
});

  //アニメーション
  function fadeAnime(){
    $('.fadein').each(function(){ //fadeUpTriggerというクラス名が
      var elemPos = $(this).offset().top+150;//要素より、50px上の
      var scroll = $(window).scrollTop();
      var windowHeight = $(window).height();
      if (scroll >= elemPos - windowHeight){
      $(this).addClass('active');// 画面内に入ったらfadeUpというクラス名を追記
      }
      });
    $('.fadein2').each(function(){ //fadeUpTriggerというクラス名が
      var elemPos = $(this).offset().top+150;//要素より、50px上の
      var scroll = $(window).scrollTop();
      var windowHeight = $(window).height();
      if (scroll >= elemPos - windowHeight){
      $(this).addClass('active');// 画面内に入ったらfadeUpというクラス名を追記
      }
      });
    $('.leftin').each(function(){ //fadeUpTriggerというクラス名が
      var elemPos = $(this).offset().top+150;//要素より、50px上の
      var scroll = $(window).scrollTop();
      var windowHeight = $(window).height();
      if (scroll >= elemPos - windowHeight){
      $(this).addClass('active');// 画面内に入ったらfadeUpというクラス名を追記
      }
      });
    $('.rightin').each(function(){ //fadeUpTriggerというクラス名が
      var elemPos = $(this).offset().top+150;//要素より、50px上の
      var scroll = $(window).scrollTop();
      var windowHeight = $(window).height();
      if (scroll >= elemPos - windowHeight){
      $(this).addClass('active');// 画面内に入ったらfadeUpというクラス名を追記
      }
      });
  
  };
  
  // 画面をスクロールをしたら動かしたい場合の記述
  $(window).scroll(function (){
    fadeAnime();/* アニメーション用の関数を呼ぶ*/
  });// ここまで画面をスクロールをしたら動かしたい場合の記述
  
  // 画面が読み込まれたらすぐに動かしたい場合の記述
  $(window).on('load', function(){
    fadeAnime();/* アニメーション用の関数を呼ぶ*/
  });// ここまで画面が読み込まれたらすぐに動かしたい場合の記述

// Lightbox機能
$(function() {
    // 画像クリック時の処理（stage_item_imgとzone_workshop内のzone_item_img）
    $('.stage_item_img, .zone_workshop .zone_item_img').click(function() {
        const imgSrc = $(this).find('img').attr('src');
        const imgAlt = $(this).find('img').attr('alt');
        
        // キャプションテキストを取得（stage_item_textまたはzone_item_text）
        let captionText = '';
        let captionTextModal = '';
        if ($(this).siblings('.stage_item_text').length > 0) {
            captionText = $(this).siblings('.stage_item_text').text();
        } else if ($(this).siblings('.zone_item_textarea').length > 0) {
            // zone_workshopの場合、zone_item_textarea内のzone_item_ttlを取得
            captionText = $(this).siblings('.zone_item_textarea').find('.zone_item_ttl').text();
            captionTextModal = $(this).siblings('.zone_item_textarea').find('.zone_item_text_modal').html();
        }
        
        // モーダルに画像とキャプションを設定
        $('#lightbox-image').attr('src', imgSrc);
        $('#lightbox-image').attr('alt', imgAlt);
        $('#lightbox-caption').text(captionText);
        $('#lightbox-caption-modal').html(captionTextModal);
        
        // モーダルを表示
        $('#lightbox-modal').fadeIn(300);
        $('body').css('overflow', 'hidden'); // スクロールを無効化
    });
    
    // 閉じるボタンクリック時の処理
    $('.lightbox-close').click(function() {
        $('#lightbox-modal').fadeOut(300);
        $('body').css('overflow', 'auto'); // スクロールを有効化
    });
    
    // モーダル背景クリック時の処理
    $('#lightbox-modal').click(function(e) {
        if (e.target === this) {
            $(this).fadeOut(300);
            $('body').css('overflow', 'auto');
        }
    });
    
    // ESCキーでモーダルを閉じる
    $(document).keydown(function(e) {
        if (e.keyCode === 27) { // ESCキー
            $('#lightbox-modal').fadeOut(300);
            $('body').css('overflow', 'auto');
        }
    });
});