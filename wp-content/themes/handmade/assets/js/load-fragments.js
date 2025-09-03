jQuery( function ($) {
   var cart_hash_key = substitutions.cart_hash_key;

   function refresh_fragments() {
       // Better to put there 'blank' string then empty string
       window.sessionStorage.setItem(cart_hash_key, 'blank'); 
       var e = $.Event("storage");

       e.originalEvent = {
           key: cart_hash_key,
       };

       $(window).trigger(e);
   }

   refresh_fragments();
   setInterval(refresh_fragments, 1000);
});
