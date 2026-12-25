let is=document.getElementById("itemList");
let cat_input = document.getElementById("category_id");
let product_input = document.getElementById("product_id");
let brand_input = document.getElementById("brand_id");
let target = document.getElementById("target");
let customerNumber = document.getElementById("customerNumber");
let btnBayar = document.getElementById("btnBayar");
let btnHint = document.getElementById("btnHint")
let formatted_price = document.getElementById("formatted-price");
let order_form = document.getElementById("order_form")
validate();

target.addEventListener('input', (e) => {
   customerNumber.value = e.target.value
   pickItems(e.target.value);
   validate();
});


async function pickItems(targetNumber){
   
   if(targetNumber.length == 4 ) {
     

      await fetchData(is, {
         url:base_url+"/product-digital/list_nominal",
         data:{
            target:targetNumber,
            category:cat_input.value
         },
         callback: function(res) {
            if (brand_input.value !== res.brand_id){
               brand_input.value=res.brand_id;
               provider = res.provider
               is.innerHTML = provider.map((group) => `
                  <div class="col-12 mt-3 mb-1 fw-bold small text-secondary">
                     ${group.name}
                  </div>
                  ${(group.product || []).map((product, i) => `
                     <div class="col-6">
                        <button class="item w-100 h-100 d-flex flex-column justify-content-between text-start" data-i="${i}" onclick="setProduct(this, '${product.id}', 'Rp ${Number(product.price).toLocaleString('id-ID')}')">
                           <div class="amt">${product.name}</div>
                           <div class="price mt-1">Rp ${Number(product.price).toLocaleString('id-ID')}</div>
                        </button>
                     </div>
                  `).join('')}
               `).join('');
            }
         }
      })
   } else if (targetNumber.length < 4) {
      is.innerHTML="";
      brand_input.value="";
   }

}

function setProduct(b,product_id, price){
   is.querySelectorAll('.item').forEach((el) => el.classList.remove('active'));
   b.classList.add("active")
   product_input.value = product_id
   formatted_price.innerText = price
   validate();
}
function validate(){
   let m = "";
   if(!customerNumber.value){
      m ='Isi nomor HP dengan benar.';
      btnHint.textContent = m;
      btnBayar.setAttribute('disabled','');
      return;
   }  else if (!product_input.value){
      m ='Pilih Product terlebih dahulu.';
      btnHint.textContent = m;
      btnBayar.setAttribute('disabled','');
      return;
   }

   btnHint.textContent="";
   document.getElementById("btnBayar").removeAttribute('disabled');
}

order_form.addEventListener('submit', async function(e) {
   e.preventDefault(); 
   const formData = new FormData(order_form);
   await fetchData(this, {
      url:base_url+"/product-digital/open_order",
      data:formData
   },btnHint
   )
});