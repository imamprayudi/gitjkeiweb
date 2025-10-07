yudi = jQuery.noConflict();
yudi(function( $ ) {
  yudi('#navbar').load('nav.php');
  yudi("#status").hide();
  let userid = '';
  let kunci = '';
  let respon = '';

  yudi("#btnSubmit").on("click", function(){
    cmdSubmit();
  });

  function cmdSubmit(){
    event.preventDefault();
    userid = yudi("#userid").val();
    kunci = yudi("#kunci").val();
    yudi.ajax({
      url:'validasi.php',
      type: 'POST',
      dataType: "text",
      data:{
        dtuserid:userid,
        dtkunci:kunci
      },
      success: function(data){
        yudi("#status").show();
        yudi("#status").text(data);
        respon = data;
        if (respon == ''){
          window.location.replace('main.php');
        }
      }
    })
  }

});
