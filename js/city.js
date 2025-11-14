function showCity()
{
    x=document.cityForm.state.options[document.cityForm.state.selectedIndex].value;

    if(x=="bamiyan")
    {
        document.getElementById('bamiyan').style.visibility="visible";
        document.getElementById('kabol').style.visibility="hidden";
    }
    else if(x=="kabol")
    {
        document.getElementById('bamiyan').style.visibility="hidden";
        document.getElementById('kabol').style.visibility="visible";
    }
}
