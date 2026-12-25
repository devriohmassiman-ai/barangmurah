const rp=n=>'Rp '+(+n).toLocaleString('id-ID'), FEE=1000;
const getOrder=()=>{try{return JSON.parse(localStorage.getItem('order'))}catch(e){return null}};
const setOrder=o=>{try{localStorage.setItem('order',JSON.stringify(o))}catch(e){}};
const OP={Telkomsel:'0811 0812 0813 0821 0822 0823 0851 0852 0853',Indosat:'0814 0815 0816 0855 0856 0857 0858',XL:'0817 0818 0819 0859 0877 0878',Axis:'0831 0832 0833 0838',Tri:'0895 0896 0897 0898 0899',Smartfren:'0881 0882 0883 0884 0885 0886 0887 0888 0889'};
const opOf=n=>Object.keys(OP).find(k=>OP[k].split(' ').some(p=>n.startsWith(p)))||'';
