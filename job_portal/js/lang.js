function setLang(lang){

const data={

en:{
title:"Smart Job Portal",
browse:"Browse Jobs",
login:"Login",
register:"Register"
},

hi:{
title:"स्मार्ट जॉब पोर्टल",
browse:"नौकरियां देखें",
login:"लॉगिन",
register:"रजिस्टर"
},

np:{
title:"स्मार्ट जागिर पोर्टल",
browse:"काम खोज्नुहोस्",
login:"लगइन",
register:"दर्ता"
}

};

document.getElementById("title").innerText=data[lang].title;
document.getElementById("browse").innerText=data[lang].browse;
}