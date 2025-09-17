  /* This function will change passed date 31-Jan-2016 as 2016-01-31 */
  function date2iso(passDate) {
    var pieces = passDate.split(' ');
    var months = {
	  'Jan' : '01',
	  'Feb' : '02',
	  'Mar' : '03',
	  'Apr' : '04',
	  'May' : '05',
	  'Jun' : '06',
	  'Jul' : '07',
	  'Aug' : '08',
	  'Sep' : '09',
	  'Oct' : '10',
	  'Nov' : '11',
	  'Dec' : '12'
    };
    //var token = passDate.split('-');
    var token = pieces[0].split('-');
    var dt = token[2] + '-' + months[token[1]] + '-' + token[0];
    if (pieces[1] != undefined) {
      dt = dt + ' ' + pieces[1];
    }
    return dt;
  }

  function date2show(passDate) {
    var months = {
	  '01' : 'Jan',
	  '02' : 'Feb',
	  '03' : 'Mar',
	  '04' : 'Apr',
	  '05' : 'May',
	  '06' : 'Jun',
	  '07' : 'Jul',
	  '08' : 'Aug',
	  '09' : 'Sep',
	  '10' : 'Oct',
	  '11' : 'Nov',
	  '12' : 'Dec'
    };
    var token = passDate.split('-');
    var dt = token[2] + '-' + months[token[1]] + '-' + token[0];
    return dt;

  }

  /* This function will change date 31-Jan-2016 as 20160131 */
  function date2number(passDate) {
    if (passDate == '') return '00000000';
    passDate = passDate.substr(0, 11);
    var months = {
	  'Jan' : '01',
	  'Feb' : '02',
	  'Mar' : '03',
	  'Apr' : '04',
	  'May' : '05',
	  'Jun' : '06',
	  'Jul' : '07',
	  'Aug' : '08',
	  'Sep' : '09',
	  'Oct' : '10',
	  'Nov' : '11',
	  'Dec' : '12'
    };
    var token = passDate.split('-');
    var dt = token[2] + months[token[1]] + token[0];
    return dt;
  }

  // function to find days between 2 dates (date1 & date2 should be in yyyy-mm-dd format //
  function daysBetweenDate(date1, date2) {
    var array1 = date1.split('-');
    var array2 = date2.split('-');
    //dt1 = new Date(parseInt(date1.substr(0,4)), parseInt(date1.substr(5,2))-1, parseInt(date1.substr(8,2)));
    //dt2 = new Date(parseInt(date2.substr(0,4)), parseInt(date2.substr(5,2))-1, parseInt(date2.substr(8,2)));
    dt1 = new Date(parseInt(array1[0]), parseInt(array1[1])-1, parseInt(array1[2]));
    dt2 = new Date(parseInt(array2[0]), parseInt(array2[1])-1, parseInt(array2[2]));
    var t1 = dt1.getTime();
    var t2 = dt2.getTime();
    var days = Math.abs(t2 - t1) / 86400000;
    return days;
  }

  function specialChar(passText, chkType) {
    var iChars = '';
    switch (chkType) {
      case 1:
        iChars = "*|,\":<>[]{}`\';()@&$#%";
        break;
      case 2:
        iChars = "*|\":<>[]{}`\';@&$#%";
        break;
      case 3:
        iChars = "*|,\":<>[]{}`\';()&$#%";
        break;
      case 4:
        //iChars = "*|\":<>[]{}`\';@&$#%\n";
        iChars = "*|\":<>[]{}`\';@$#%";
        break;
      case 5:
        iChars = "*|,\":<>[]{}`\';@$#%";
      case 6:
        iChars = "*|,\":<>[]{}`\';$#";
        break;
    }
    for (var i=0; i<passText.length; i++) {
      if (iChars.indexOf(passText.charAt(i)) != -1){
        return true;
      }
    }
    return false;
  }

  function popupwindow(url, title, w, h) {
    var left = (screen.width/2)-(w/2);
    var top = (screen.height/2)-(h/2);
    return window.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
  } 

  function PopupCenter(url, title, w, h) {
    var left = (screen.width/2)-(w/2);
    var top = (screen.height/2)-(h/2);
    var targetWin = window.open (url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
    return targetWin;
  } 
