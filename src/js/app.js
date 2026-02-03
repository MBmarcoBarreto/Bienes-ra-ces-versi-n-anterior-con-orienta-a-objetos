document.addEventListener('DOMContentLoaded', function(){
    eventListeners();

    darkMode();
});

function darkMode(){

    const prefiereDarkMode = window.matchMedia('(prefers-color-scheme: dark)');

    console.log(prefiereDarkMode.matches);

    if(prefiereDarkMode.matches){
        document.body.classList.add('dark-mode');
    }else {
        document.body.classList.remove('dark-mode');
    }

    prefiereDarkMode.addEventListener('change',function(){
        if(prefiereDarkMode.matches){
            document.body.classList.add('dark-mode');
        }else {
            document.body.classList.remove('dark-mode');
        }
    });

    const botoDark = document.querySelector('.dark-mode-boton');

    botoDark.addEventListener('click',function(){
        document.body.classList.toggle('dark-mode');
       
    });
}


function eventListeners(){
    const mobilMenu = document.querySelector('.mobile-menu');

    mobilMenu.addEventListener('click',function(){
        const navegacion = document.querySelector('.navegacion');

        if(navegacion.classList.contains('mostrar')){
            navegacion.classList.remove('mostrar');
        }else {
            navegacion.classList.add('mostrar');
        }
    });
}