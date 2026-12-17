
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<?
	/**** Class Database ****/
	Class MyDatabase
	{
		/**** function connect to database ****/
		function MyDatabase()
		{
//		$strHost = "202.28.94.208";
//        $strDB = "complain";
//        $strUser = "jaroonluk";
//        $strPassword = "26072527";

            $strHost = "10.104.177.21";
            $strDB = "complain";
            $strUser = "scit";
            $strPassword = "it[[sciLkl9iN";

				$this->objConnect = mysql_connect($strHost,$strUser,$strPassword);
				$this->DB = mysql_query("set NAMES utf8");
				$this->DB = mysql_select_db($strDB);
		}

		/**** function insert record ****/
		function fncInsertRecord()
		{
				$strSQL = "INSERT INTO $this->strTable ($this->strField) VALUES ($this->strValue) ";
				return mysql_query($strSQL);
		}

		/**** function select record ****/
		function fncSelectRecord()
		{
				$strSQL = "SELECT * FROM $this->strTable WHERE $this->strCondition ";
				$objQuery = @mysql_query($strSQL);
					return  $objQuery;
		}
       /**** function select record ****/
		function fncSelectRecordNoCondition()
		{
				$strSQL = "SELECT * FROM $this->strTable ";
				$objQuery = @mysql_query($strSQL);
				return  $objQuery;
		}
		/**** function update record (argument) ****/
		function fncUpdateRecord($strTable,$strCommand,$strCondition)
		{
				$strSQL = "UPDATE $strTable SET  $strCommand WHERE $strCondition ";
				return @mysql_query($strSQL);
		}

		/**** function delete record ****/
		function fncDeleteRecord()
		{
				$strSQL = "DELETE FROM $this->strTable WHERE $this->strCondition ";
				return @mysql_query($strSQL);
		}
		
		//Lookup 1 �����
	  function SearchParaOne($id,$table,$field)
	{

		 $strSQL = "SELECT * FROM $table  WHERE id=$id ";
				$objQuery = @mysql_query($strSQL);
		 
       		$row1 = mysql_fetch_array($objQuery); 
		 $data2=$row1[$field];
		
		
		return  $data2 ;
	}
	
		//Get status
	  function GetStatus($id)
	{

		
		 $strSQL = "SELECT * FROM status   WHERE status_id =$id ";
				$objQuery = @mysql_query($strSQL);
		 
       		$row1 = mysql_fetch_array($objQuery); 
		 $data2=$row1[status_name ];
		
		
		return "$data2 ";
	}
	 function countRow($strCon )
	{

		
		 $strSQL = "SELECT * FROM complaints  WHERE $strCon ";
				$objQuery = @mysql_query($strSQL);
		 
       		$row1 = mysql_num_rows($objQuery); 
		
		mysql_free_result($objQuery);

		
		return  $row1 ;
	}

		/*** end class auto disconnect ***/
		function __destruct() {
				return @mysql_close($this->objConnect);
	    }
	}			

?>
