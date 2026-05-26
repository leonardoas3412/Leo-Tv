const puppeteer = require('puppeteer');
const sqlite3 = require('sqlite3');

const db = new sqlite3.Database('newpipe.db', (error) => {
  if (error) console.log(error);
});


var nao_foi = []

var titulo = [];
var duracao = [];
var urls = [
'https://www.youtube.com/watch?v=bbm3rMADA0c',
'https://www.youtube.com/watch?v=o8HEfReQ6co',
'https://www.youtube.com/watch?v=YbQ3WsUhZD4',
'https://www.youtube.com/watch?v=9-N-403T-Sw',
'https://www.youtube.com/watch?v=RNQfncKPLuk',
'https://www.youtube.com/watch?v=7l7yKadcrjY',
'https://www.youtube.com/watch?v=HEL-YWZJGGw',
'https://www.youtube.com/watch?v=iobvVl8jZ5o',
'https://www.youtube.com/watch?v=--slRywdonM',
'https://www.youtube.com/watch?v=t4kyUcKaJ-g',
'https://www.youtube.com/watch?v=Sp6Y83rdISo',
'https://www.youtube.com/watch?v=Zkn2fgbFQvg',
'https://www.youtube.com/watch?v=8MAz6MH2CaA',
'https://www.youtube.com/watch?v=eHdDS2e_qf0',
'https://www.youtube.com/watch?v=EyKrUtxJGGU',
'https://www.youtube.com/watch?v=6OokP-NE49k',
'https://www.youtube.com/watch?v=bwO8EZf0gLI',
'https://www.youtube.com/watch?v=ViuAO5lzEvQ',
'https://www.youtube.com/watch?v=4yBEqI74TUI',
'https://www.youtube.com/watch?v=eJiVG4eODtk',
'https://www.youtube.com/watch?v=9A9l8v4GJCo',
'https://www.youtube.com/watch?v=_S10GQukJvA',
'https://www.youtube.com/watch?v=C3tiSE1QJQ4',
'https://www.youtube.com/watch?v=mCzHAyMINic',
'https://www.youtube.com/watch?v=Y6xMpft21xU',
'https://www.youtube.com/watch?v=bBTbTTeiiPQ',
'https://www.youtube.com/watch?v=89RNzZs6Rpk',
'https://www.youtube.com/watch?v=eCZW--yF1qg',
'https://www.youtube.com/watch?v=uE4wiVA4YBw',
'https://www.youtube.com/watch?v=KLu-Z6mcODs',
'https://www.youtube.com/watch?v=SAbyTbP2bjw',
'https://www.youtube.com/watch?v=gh2RXE9BIN8',
'https://www.youtube.com/watch?v=1mkBbEErS20',
'https://www.youtube.com/watch?v=KCc4TEbZCmc',
'https://www.youtube.com/watch?v=pYZK1xiNMEg',
'https://www.youtube.com/watch?v=i74ueEU6zIE',
'https://www.youtube.com/watch?v=CPM6IuKIe0Q',
'https://www.youtube.com/watch?v=0MNgz4p3gJI',
'https://www.youtube.com/watch?v=tp1hpIq0qTg',
'https://www.youtube.com/watch?v=9YeUw9dQNiI',
'https://www.youtube.com/watch?v=EKcZS-0Vfg8',
'https://www.youtube.com/watch?v=ML1fgVfxuRU',
'https://www.youtube.com/watch?v=BQ2eHpFruEM',
'https://www.youtube.com/watch?v=t-ffyrrUyRw',
'https://www.youtube.com/watch?v=_LnM7pSkmkM',
'https://www.youtube.com/watch?v=0Eub-aQs-44',
'https://www.youtube.com/watch?v=MI9cdxETA4c',
'https://www.youtube.com/watch?v=KXnEGN1uHE0',
'https://www.youtube.com/watch?v=zy-1NrYKca4',
'https://www.youtube.com/watch?v=FfuBTxPILd4',
'https://www.youtube.com/watch?v=iE3_JWR-yaE',
'https://www.youtube.com/watch?v=Hmq-up8VxrU',
'https://www.youtube.com/watch?v=Hf9ejICIN-Q',
'https://www.youtube.com/watch?v=N9VqFkbIZPs',
'https://www.youtube.com/watch?v=UQcVfOQQ5FM',
'https://www.youtube.com/watch?v=JBJlh08FTG0'

]
var id=[];
var thumbs=[];
var uploader=[];
var view_count=[];

var data=[];
//var is_upload_date_approximation;

(async ()=> {
	//Abre o navegador
    var browser = await puppeteer.launch({headless: false,args: ['--no-sandbox']});
    var page = await browser.newPage();
 
    
    
    for(var c=0;c<urls.length;c++){
    console.log(100*c/urls.length+'%');//Por centagem
    
     id[c] = urls[c].substr(urls[c].indexOf('=') + 1);
    	thumbs[c] =' https://i.ytimg.com/vi_webp/'+id[c]+'/maxresdefault.webp';
    
    
    //Vai a pagina
    await page.goto(urls[c]);
    
    
	//VRIFICA SE VIDEO EXISTE
	
	
try {

  // ...


    
   
    
	// Espera os bicho carregarem
   await page.waitForSelector('.title.style-scope.ytd-video-primary-info-renderer');
   await page.waitForSelector('span.ytp-time-duration');
    await page.waitForSelector('ytd-channel-name');
   //  await page.waitForSelector('view-count style-scope ytd-video-view-count-renderer');
   
   //Vai la pega e coloca na variavel
     titulo[c] = await page.evaluate(()=>{// Tudo que vai ser executado no browser
      		return document.querySelector('.title.style-scope.ytd-video-primary-info-renderer').innerText;
      		
      		
      
      });
      
    	      duracao[c] = await page.evaluate(()=>{// Tudo que vai ser executado no browser
		// return    document.querySelector('span.ytp-time-duration').textContent;
     
      		var hora = document.querySelector('span.ytp-time-duration').textContent;
      		
      		var time = hora.split(":");
    
    		
		
      		if(time.length==3){
      		return parseInt(time[0]*60*60)+parseInt(time[1]*60)+parseInt(time[2]);
      				
      		
      		}
      		if(time.length==2){
      		return parseInt(time[0]*60)+parseInt(time[1]);
      		}
      		if(time.length==1){
      		return parseInt(time[0]);
      		}
      		
      		
      
      
    	    });
      
	    uploader[c] = await page.evaluate(()=>{// Tudo que vai ser executado no browser
	      
	      		return document.querySelector('.ytd-channel-name').innerText;
	      		
	      		
	      
	    });
      
            view_count[c] = await page.evaluate(()=>{// Tudo que vai ser executado no browser
      
      		var str= document.querySelector('.view-count').innerText;
      		
      		


  		  var numsStr = str.replace(/[^0-9]/g,'');
  		  
  		  return numsStr;
  		  
   			



      	    });
      	    
      	                data[c] = await page.evaluate(()=>{// Tudo que vai ser executado no browser
      
      		var str= document.querySelector('.style-scope.ytd-video-primary-info-renderer').innerText;
      		
      		

		// emailExemplo = "2 Horas de Canto Gregoriano Católico Medieval Templários Latim\n426.046 visualizações12 de out. de 2019\n13 MIL\nNÃO GOSTEI\nDownload\n720\nCOMPARTILHAR\nCLIPE\nSALVAR";
		
		resultado = str.substring(str.indexOf("visualizações")+ 13, str.indexOf("NÃO GOSTEI")-2);
		
		
		//resultado = resultado.substring(1, resultado.indexOf("/n"));
		
		var dia = resultado.substring(0, resultado.indexOf("de")-1);
		
		var part2 = resultado.substring(resultado.indexOf("de"));
		
		var part3 = part2.substring(3,16);
		
		var mesano =  part3.split(" ");
		
		var ano = mesano[2];
		var mes = mesano[0];
		
		
		
		if(mes=='jan.'){mes='1';}
		if(mes=='fev.'){mes='2';}
		if(mes=='mar.'){mes='3';}
		if(mes=='abr.'){mes='4';}
		if(mes=='mai.'){mes='5';}
		if(mes=='jun.'){mes='6';}
		if(mes=='jul.'){mes='7';}
		if(mes=='ago.'){mes='8';}
		if(mes=='set.'){mes='9';}
		if(mes=='out.'){mes='10';}
		if(mes=='nov.'){mes='11';}
		if(mes=='dez.'){mes='12';}
		
		var data =dia+'-'+mes+'-'+ano;
		
		return data;

      	    });
      	    
      	    
      	   
      
    
     
      
      //is_upload_date_approximation = 1;
      

      
 db.serialize(() => {


    
	 var stmt = db.prepare('insert into streams (uid,service_id,url,title,stream_type,duration,uploader,thumbnail_url)  values (?,?,?,?,?,?,?,?)');
	
	
	      
	      	           stmt.run(
			      null,
			      0,   
			      urls[c],
			      titulo[c],
			      'VIDEO_STREAM',
			      duracao[c],
			      uploader[c],
			      thumbs[c],
			 
			    );
				      
	      
	      
	            console.log(
      '\n'+null+
      '\n'+0+
      
      '\n'+urls[c]+
      '\n'+titulo[c]+
      '\n'+duracao[c]+
      '\n'+'VIDEO_STREAM'+
      '\n'+uploader[c]+
      

      '\n'+thumbs[c]+
     // '\n'+view_count[c]+
    //  '\n'+data[c]+

      
     
      '\n' 
      
      );
      
	
   stmt.finalize();
	   });

	
} catch (error) {
 
 			try{
 			await page.waitForSelector(".style-scope.yt-player-error-message-renderer");     
      			  console.log('ERRO DESSE VIDEO '+urls[c]); 
      			  nao_foi.push(urls[c]);
      			  
     			 }  catch (erro) {    
     			 		try{ 
      			    		await page.waitForSelector(".ytp-error-content-wrap-reason");
 			 				console.log('ERRO DESSE VIDEO '+urls[c]); 
 			 				nao_foi.push(urls[c]);
 			 			}catch (erro) {
 			 			    await page.waitForSelector(".html5-ypc-title");
 			 				console.log('ERRO DESSE VIDEO '+urls[c]); 
 			 				nao_foi.push(urls[c]);
 			 			}
 			 
 			 }
      }
   
      
    }
    	console.log('*******Urls que não foram adicionadas*******');
	console.log(nao_foi); 
      db.close();
    await browser.close();
})();





