const puppeteer = require('puppeteer');
//const sqlite3 = require('sqlite3');

//const db = new sqlite3.Database('newpipe.db', (error) => {
  //if (error) console.log(error);
//});


var urls ="https://www.youtube.com/playlist?list=PLwVugtrjdQEMT6Y-lULIZ-ATAocDRZ9-H";



(async ()=> {
	//Abre o navegador
    var browser = await puppeteer.launch({headless: false});
    var page = await browser.newPage();
 
        //Vai a pagina
    await page.goto(urls);   
    // Espera os bicho carregarem
   await page.waitForSelector('.yt-simple-endpoint.style-scope.ytd-playlist-video-renderer');
   
   
 await scrollToBottom(page);
  await page.waitFor(3000);

    var vet =  await page.evaluate(() => 
       Array.from(document.querySelectorAll('.yt-simple-endpoint.style-scope.ytd-playlist-video-renderer'), 
       e => e.href));
       
       
       var nome =  await page.evaluate(() => 
       Array.from(document.querySelectorAll('.yt-simple-endpoint.style-scope.ytd-playlist-video-renderer'), 
       e => e.title));
  	// vet =   await page.evaluate(()=>{// Tudo que vai ser executado no browser
  	 	 
  		  //return document.querySelector('.yt-simple-endpoint.style-scope.ytd-playlist-video-renderer'); 
      	   // });
//  console.log(vet.length);
   
   
   for (let i = 0; i < vet.length; i++) {
 		  //console.log(nome[i]);
 		  
 		vet[i]=  vet[i].substring(0,vet[i].indexOf("&list"));
 		  
 		console.log('"'+vet[i]+'",');
 		
	}
    
   
    await browser.close();
})();


async function scrollToBottom(page) {
  const distance = 5000; // should be less than or equal to window.innerHeight
  const delay = 500;
  while (await page.evaluate(() => document.scrollingElement.scrollTop + window.innerHeight < document.scrollingElement.scrollHeight)) {
    await page.evaluate((y) => { document.scrollingElement.scrollBy(0, y); }, distance);
    await page.waitFor(delay);
  }
}


