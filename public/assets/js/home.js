document.addEventListener("DOMContentLoaded", function() {
   document.querySelectorAll('.cat-btn:not(.soon)').forEach(
      b => b.onclick = () =>  window.location.href = base_url+"product-digital/category/"+b.dataset.slug
   );
   
   document.querySelector('#chkForm').onsubmit = async(e) =>{
      e.preventDefault();
      let errSection = document.getElementById('chkErr');
      let checkCode = document.getElementById('chkCode').value;
      let checkNumber = document.getElementById('chkTarget').value;
      let resp = await fetchData("#chkForm", {
         url:base_url+"transaksi/cari",
         data:{
            code:checkCode,
            number:checkNumber,
            callback:function(res){
               
            }
         }
      }, errSection );
   }
   

   









   
});


