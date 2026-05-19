<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
class faculty_details
{
    public function verifyUser($dbo,$un,$pw)
    {
        $rv=["id"=>-1,"status"=>"ERROR"];
        $column = $this->getUsernameColumn($dbo);
        if($column===null)
        {
            return ["id"=>-1,"status"=>"Faculty username column not found"];
        }

        $c="select id,password from faculty_details where $column=:un";
        $s=$dbo->conn->prepare($c);
        try{
           $s->execute([":un"=>$un]);
           if($s->rowCount()>0)
           {
               $result=$s->fetchAll(PDO::FETCH_ASSOC)[0];
               if($result['password']==$pw)
               {
                  //all ok
                  $rv=["id"=>$result['id'],"status"=>"ALL OK"];
               }
               else{
                  //pw does not match
                  $rv=["id"=>$result['id'],"status"=>"Wrong password"];
               }
           }
           else{
            //user name does not exists
            $rv=["id"=>-1,"status"=>"USER NAME DOES NOT EXISTS"];
           }
        }
        catch(PDOException $e)
        {

        }
        return $rv;
    }

    private function getUsernameColumn($dbo)
    {
        $possibleColumns=["username","user_name"];
        foreach($possibleColumns as $column)
        {
            $c="SHOW COLUMNS FROM faculty_details LIKE '$column'";
            $s=$dbo->conn->prepare($c);
            try{
                $s->execute();
                if($s->rowCount()>0)
                {
                    return $column;
                }
            }
            catch(PDOException $e)
            {

            }
        }
        return null;
    }
    public function getCoursesInASession($dbo,$sessionid,$facid)
    {
      $rv=[];
      $c="select cd.id,cd.code,cd.title from 
      course_allotment as ca,course_details as cd
      where ca.course_id=cd.id and faculty_id=:facid and session_id=
      :sessionid";
      $s=$dbo->conn->prepare($c);
      try{
        $s->execute([":facid"=>$facid,":sessionid"=>$sessionid]);
        $rv=$s->fetchAll(PDO::FETCH_ASSOC);
      }
      catch(Exception $e)
      {

      }
      return $rv;
    }
}
?>

