async function fetchData(el, options = {}, errSection=null) {    
    //  selector string ('#id') atau elemen DOM langsung
    const element = typeof el === 'string' 
        ? document.querySelector(el) 
        : el;

    showLoading(element);

    const config = {
        url: '',
        data: null,
        callback: null,
        ...options
    };

    if (errSection){
        errSection.textContent='';
        errSection.classList.add("d-none")
    }

    try {

        let bodyData = config.data;
        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };

        // Jika config.data berupa objek biasa (bukan FormData), ubah menjadi URLSearchParams
        if (config.data && !(config.data instanceof FormData) && typeof config.data === 'object') {
            bodyData = new URLSearchParams(config.data);
            // headers['Content-Type'] = 'application/json; charset=UTF-8';
        }

        const response = await fetch(config.url, {
            method: 'POST',
            headers: headers,
            body: bodyData
        });

        hideLoading(element);

        

        // parse json
        let res = null;
        try {
            res = await response.json();} 
        catch (jsonErr) {
             sweetAlertAutohide('Error', "Invalid Response");
             return;       
        }


        // status 401
        if (!response.ok){
            if (response.status === 401){
                if (res && res.success == "-1") {
                    sweetAlertConf1('Error', res.message, function(confirmRes) {
                        if (confirmRes) window.location.href = base_url + 'login';
                    });
                } else{
                    const message = (!res || !res.message) ? "Invalid Response Format" : res.message;
                    sweetAlertAutohide('Error', message);
                }
            } else{
                const message = (res && res.message) ? res.message : `Error response status (${response.status})`;
                show_error(message, errSection);
            }

            return;
        }

        // return callback
        if (typeof config.callback === 'function') {
            config.callback(res.data);
        }

        return res.data;
        

    } catch (error) {
        hideLoading(element);
        sweetAlertAutohide('Error5', "error: " + error);
    }
}

function show_error(msg, errSection, interval=3000){
    if (errSection){
        errSection.innerHTML = "<p class='text-danger'>"+msg+"</p>";
        errSection.classList.remove('d-none');
    } else{
        sweetAlertAutohide('Error', msg, interval);
    }
}

function showLoading(selector) {
    // selector.innerHTML= "";
  //   selector.classList.add('loader-section');
  //   selector.querySelector('.loading-overlay')?.remove();
  //   selector.insertAdjacentHTML('beforeend', `<div class="loading-overlay position-absolute 
  //             top-0 start-0 w-100 h-100
  //             bg-opacity-75
  //             d-flex flex-column align-items-center justify-content-center">
  //    <div class="spinner-border text-primary" role="status">
  //       <span class="visually-hidden">Loading...</span>
  //    </div>
  //    <div class="text-primary">loading</div>

  // </div>`);

  selector.classList.add('loader-section', 'position-relative');
selector.querySelector('.loading-overlay')?.remove();

selector.insertAdjacentHTML('beforeend', `
   <div class="loading-overlay position-absolute top-0 start-0 w-100 bg-white bg-opacity-75" 
        style="z-index: 10; height: ${selector.scrollHeight || 150}px;">
      
      <div class="position-sticky top-50 translate-middle-y d-flex flex-column align-items-center justify-content-center py-3">
         <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
         </div>
         <div class="text-primary mt-1 small fw-semibold">loading</div>
      </div>

   </div>
`);
   
}

function hideLoading(selector) {
   const el = typeof selector === 'string' 
    ? document.querySelector(selector) 
    : selector;
   
   if (!el) return;

   el.querySelector('.loading-overlay')?.remove();
   el.classList.remove('loader-section');
}
