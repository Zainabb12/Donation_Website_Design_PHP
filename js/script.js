// Client-side form validation (Module pattern)
const ContactModule = (function(){
    const form = document.getElementById('contactForm');
    const errorDiv = document.getElementById('formError');
    function validateEmail(email){
        return /^\S+@\S+\.\S+$/.test(email);
    }
    function showError(msg){
        if(errorDiv) errorDiv.textContent = msg;
    }
    function clearError(){ if(errorDiv) errorDiv.textContent = ''; }

    function init(){
        if(!form) return;
        form.addEventListener('submit', function(e){
            clearError();
            const name = form.querySelector('#name').value.trim();
            const email = form.querySelector('#email').value.trim();
            const message = form.querySelector('#message').value.trim();
            if(name.length < 2){ showError('Please enter your name (at least 2 characters).'); e.preventDefault(); return; }
            if(!validateEmail(email)){ showError('Please enter a valid email address.'); e.preventDefault(); return; }
            if(message.length < 5){ showError('Please enter a message (at least 5 characters).'); e.preventDefault(); return; }
            const submitBtn = form.querySelector('button[type=submit]');
            if(submitBtn){ submitBtn.textContent = 'Sending...'; submitBtn.disabled = true; }
        });
    }
    return { init };
})();

document.addEventListener('DOMContentLoaded', function(){
    ContactModule.init();
});

// image popup kept
document.querySelectorAll('.image-container img').forEach(image => {
    image.onclick = () => {
        const pop = document.querySelector('.pop-image');
        if(!pop) return;
        pop.style.display = 'block';
        pop.querySelector('img').src = image.getAttribute('src');
    }
});

if(document.querySelector('.pop-image span')){
    document.querySelector('.pop-image span').onclick = () => {
        document.querySelector('.pop-image').style.display = 'none';
    }
}


// Enhanced client-side validation and UX feedback
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('contactForm');
  if(!form) return;
  const btn = form.querySelector('button[type=submit]');
  const errDiv = document.getElementById('formError');
  function showError(msg){ if(errDiv){ errDiv.textContent = msg; errDiv.classList.add('form-error'); errDiv.setAttribute('role','alert'); } }
  function clearError(){ if(errDiv){ errDiv.textContent = ''; errDiv.classList.remove('form-error'); errDiv.removeAttribute('role'); } }
  form.addEventListener('submit', function(e){
    clearError();
    const name = form.querySelector('#name').value.trim();
    const email = form.querySelector('#email').value.trim();
    const message = form.querySelector('#message').value.trim();
    if(name.length < 2){ e.preventDefault(); showError('Please enter your name (min 2 characters).'); form.querySelector('#name').focus(); return; }
    const emailRe = /^\S+@\S+\.\S+$/;
    if(!emailRe.test(email)){ e.preventDefault(); showError('Please enter a valid email address.'); form.querySelector('#email').focus(); return; }
    if(message.length < 5){ e.preventDefault(); showError('Please enter a message (min 5 characters).'); form.querySelector('#message').focus(); return; }
    if(btn){ btn.disabled = true; btn.textContent = 'Sending...'; }
  });
});