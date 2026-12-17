const {chromium}=require('playwright');
(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1527},deviceScaleFactor:2});
for(const k of ['mercantil','informatico']){await p.goto('file:///home/user/romanicompliance/flyers/flyer-'+k+'.html');await p.screenshot({path:'/home/user/romanicompliance/flyers/flyer-'+k+'.png'});
await p.pdf({path:'/home/user/romanicompliance/flyers/flyer-'+k+'.pdf',width:'1080px',height:'1527px',printBackground:true});}
await b.close();})();
