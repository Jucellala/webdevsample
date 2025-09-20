<!DOCTYPE html>
<html>
    <head> 
        <title>  tryyy  </font></title>
    </head>
    <div>
    <body bgcolor="yellow" text="blue">
        <table border="2" bgcolor="white" width="100" height="100">
            <tr>
                <td table bgcolor="#FFFF00"> <font size="7"> hello </font> </td>
                <td table bgcolor="(255, 255, 0)"> bakit </td>
            </tr>
            <tr table bgcolor="yellow">
                <td> 
                   <font color="red"> henlo </font>
                </td>
                <td table bgcolor="violet" >
                    <font color="green"> why </font> 
                     </td>
            </tr>
        </table>
        <table border="2">
            <tr>
                <td table background="images/dog.jpg"> heloooo </td>
                <td> hiii </td>
            </tr>
            <tr>
                <td table bgcolor="yellow"> heeeeeeeey </td>
                <td table background="images/dog.jpg"> looooe </td>
            </tr>
        </table>
        <font size = "1">Font size = "1"</font><br />
        <font size = "2">Font size = "2"</font><br />
        <font size = "3">Font size = "3"</font><br />
        <font size = "4">Font size = "4"</font><br />
        <font size = "5">Font size = "5"</font><br />
        <font size = "6">Font size = "6"</font><br />
        <font size = "7">Font size = "7"</font>

        <font size = "-1">Font size = "-1"</font><br />
<font size = "+1">Font size = "+1"</font><br />
<font size = "+2">Font size = "+2"</font><br />
<font size = "+3">Font size = "+3"</font><br />
<font size = "+4">Font size = "+4"</font>
<font face="arial"> this is times new roman </font> <br>
<font color="pink"> this is color pink  </font> <br>
<font color="black"> this is color black </font>
<basefont face = "arial, verdana, sans-serif" size = "2" color = "#ff0000">
    <p>This is the page's default font.</p>
    <h2>Example of the &lt;basefont&gt; Element</h2>
    <p><font size = "+2" color = "darkgray">
    This is darkgray text with two sizes larger
    </font>
    </p>
    <p><font face = "courier" size = "-1" color = "#000000">
    It is a courier font, a size smaller and black in color.
    </font>
    </p>

    <form action="index.php" method="get">
        <label>USERNAME: </label> <br>
        <input type="text" name="username"> <br>
        <label>PASSWORD: </label>
        <input type="password" name="password"> <br>
        <input type="submit" value="log_in">
    </form>
    </body>
</html>
<?php
echo "{$_GET["username"]} <br>"; //Display username
echo "{$_GET["password"]} <br>"; //Display password
?>
