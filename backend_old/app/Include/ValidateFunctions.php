<?php 
function validate_email($string)
{

list( $name, $address) = split( "@", $string );

if ( (strlen($name) >= 1) && (strlen($address) >= 1))
    {
    $a = strrpos($string, '@');
    $b = strpos($string, '@');
    if ($a == $b)
        {
        list( $domain, $type) = split( ".", $address );
        if ( (strlen($domain) >= 1) && (strlen($type) >= 1) )
            return(1);                    
        }
    else
        return(0);
    }

else
    return(0);

}
?>

