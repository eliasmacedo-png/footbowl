const tabs = document.querySelectorAll('.tab_btn');
const all_content = document.querySelectorAll('.content');

tabs.forEach((tab, index)=>{
    tab.addEventListener('click',(e)=>{
    tabs.forEach(tab=>{tab.classList.remove('active')});
    tab.classList.add('active');

    var line = document.querySelector('.line');

    line.style.width = e.target.offsetWidth + 'px';
    line.style.left = e.target.offsetLeft + 'px';
    all_content.forEach(content=>{content.classList.remove('active')});
    all_content[index].classList.add('active');
    })
})

const mnlat = document.getElementById('menulat');
const brlat = document.getElementById('start');
const btlat = document.getElementById('menultl');
const mnltl = document.querySelector('.menu_lat');

mnlat.addEventListener('click',(e)=>{
    mnltl.style.left = '0';
})
btlat.addEventListener('click',(e)=>{
    mnltl.style.left = '-500px';
})
