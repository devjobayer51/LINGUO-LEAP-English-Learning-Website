const toggle=document.querySelector('.menu-toggle');
const links=document.querySelector('.nav-links');
if(toggle&&links){toggle.addEventListener('click',()=>{links.classList.toggle('open');toggle.setAttribute('aria-expanded',links.classList.contains('open')?'true':'false')})}
document.querySelectorAll('[data-year]').forEach(el=>el.textContent=new Date().getFullYear());
document.querySelectorAll('form[data-contact-form]').forEach(form=>{
  form.addEventListener('submit',e=>{
    const status=form.querySelector('.form-status');
    if(form.dataset.mode==='php') return;
    e.preventDefault();
    const data=new FormData(form);
    const subject=encodeURIComponent('LINGUO LEAP website enquiry');
    const body=encodeURIComponent(`Name: ${data.get('name')||''}\nEmail: ${data.get('email')||''}\nPhone: ${data.get('phone')||''}\nCourse: ${data.get('course')||''}\n\n${data.get('message')||''}`);
    if(status) status.textContent='Opening your email app so you can send this enquiry.';
    window.location.href=`mailto:mdmojahidulislamnafiz01@gmail.com?subject=${subject}&body=${body}`;
  });
});
