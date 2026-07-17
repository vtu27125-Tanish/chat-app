<?php
include("config.php");
if(isset($_POST['register'])){
    $username = trim($_POST['username']??'');
    $password = trim($_POST['password']??'');
    $confirm  = trim($_POST['confirm']??'');
    if(strlen($username)<3)         $error="Username must be at least 3 characters";
    elseif(strlen($password)<6)     $error="Password must be at least 6 characters";
    elseif($password!==$confirm)    $error="Passwords do not match";
    else{
        $s=mysqli_prepare($conn,"SELECT id FROM users WHERE LOWER(username)=LOWER(?)");
        if(!$s){ $error="DB error: ".mysqli_error($conn); } else {
        mysqli_stmt_bind_param($s,"s",$username); mysqli_stmt_execute($s); mysqli_stmt_store_result($s);
        if(mysqli_stmt_num_rows($s)>0) $error="Username already taken";
        else{
            $h=password_hash($password,PASSWORD_DEFAULT);
            $s2=mysqli_prepare($conn,"INSERT INTO users(username,password,created_at) VALUES(?,?,NOW())");
            if($s2){ mysqli_stmt_bind_param($s2,"ss",$username,$h); mysqli_stmt_execute($s2); mysqli_stmt_close($s2); }
            $success="Account created! You can now sign in.";
        }
        mysqli_stmt_close($s); }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="data:image/png;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAUDBAQEAwUEBAQFBQUGBwwIBwcHBw8LCwkMEQ8SEhEPERETFhwXExQaFRERGCEYGh0dHx8fExciJCIeJBweHx7/2wBDAQUFBQcGBw4ICA4eFBEUHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh7/wAARCAEAAQADASIAAhEBAxEB/8QAHAABAAICAwEAAAAAAAAAAAAAAAYHAQUCAwQI/8QAPxAAAQMDAQUFBgQEBgEFAAAAAQACAwQFEQYHEiExQVFhcYGhEyIjkbHBFDJCUmJy0eEVJDOCkvA1Q1NjosL/xAAcAQEAAgMBAQEAAAAAAAAAAAAABAYCBQcDAQj/xAA0EQACAgEBBQYFAwQDAQAAAAAAAQIDBBEFEiExQQZRYXGx0ROBocHwMpHhFBUiUhYjQvH/2gAMAwEAAhEDEQA/APjJERAF30tLPVO3YYy7tPQea99qtTpwJqkOZH0byLv6Bb+NjI2BjGta0cgBgL2hU3xZi5aGppbHE0A1Ehef2t4D5rYQ0VJF+SnjBHUjJ9V6EUhQiuSMG2zDQGjDQAOwBZRFkfAiIgCIiAIiIAiIgCIiAIiIAiIgCIiALBAIwQCD0KyiA6JqOllHxKeM9+7g+i19VY4X8aeR0Z7HcQtuixcIvmgm0RCro6ildiaMgdHDiD5rzqava17S17Q5p5gjIK0V1tBjBmpQXN6x8yPBR50tcUZqXeadEReJmFtbHbxO4VEw+G0+6P3H+i8NDTuqapkI/UeJ7B1Kl0bGxxtjYMNaMAdy9qobz1ZjJ6cDkiIpR5hERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAaG/W8MJq4R7pPvt7O9aZTZwDmlrgCCMEHqolcqY0lW+Lju82E9Qot0NHqjOL6G201T7sL6gji47rfAc/8AvctwvPbo/ZUEMeMEMBPieK9CkQWkUjB8WERFkAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgC1Wo6f2lIJwPejPHwP91tV1VUftqaWL9zSFjJarQJ6M7GgNaGjkBgLKIsgEREAREQBERAERem3UFbcZ/YUFJNUyftjYTjx6DzX2MXJ6Jas+NpLVnmRTq07NLrOGvuFXT0bTzY34j8eXAfNSWh2bafgANQ+sqnDGd6TcB8mj7rb0bCzbVru6efD+foa+zamNXw118ioEwexXnDovS8QIFngfk5+I5zvqVyfo/TDmlpslIMjGQCD5HKmLsxk6fqj9fYj/AN6p/wBX9PcopFc9Xs90zM3EdNUU5xjMU7vnh2VH7rswcMutl0B54jqWY/8As3+ig5excjEg7LGt1dddPXQ9obXxpc3p5lcIrEtmzCY4dc7myMdWU7N4/wDJ3D0UgpNn2moR8SCoqTjGZZz9G4VfysuGLN12JqS6aaeuhhbtrFremrfkvfQpvBRXlHo/TDGBgstK7A5u3iT4knisTaN0xK3dNnp2cc5jLmn5gqJ/dqu5/T3I/wDyCjX9L+nuUcit+t2daenDjB+LpXHONyXeA8nA/VRy67NLjDvPt1dBVN6MlHs3/PiPovevaNE+unmSats4lnDe08/zQgaL13O23C2TeyuFHNTP6e0bgHwPI+S8impqS1Rs4yUlrF6oIiL6ZBERAEREAREQBERAEREAREQBZjY+R7Y42ue9xDWtaMkk8gAuyjpqisqo6WlhfNPK7dYxo4uKubQ+kaWwU7aidrJ7k4e/LzEef0s7u/mVstnbNtzp6R4RXN/nUhZmbDFjq+L6IjOktnL5Ayr1AXRt4EUjD7x/nPTwHHvVj0NHS0NM2mo6eKnhbyZG3A/uu9FfMPZ9GHHStce/qyrZGXbkPWb+XQIiKaRgsE4QnC4niqx2g7S1bKXw4LesfTovF+3XwMJzUQTlERckztpZOfZ8TIm2/ovJdCO5NvichyWC3sWRyWV3bN2fjZ1Xw8iCkvTyfNEppPmcPFFyIyFxPBcl7Q9mLdlv4tb3q316rz9/Qjzhu8QiIqqeZ1VVPBV07qephjmhd+ZkjQ5p8iq91Xs7aQ+qsDsHmaR7uH+xx+h+asdF70ZFlD1gyVjZl2NLWt/LofOU8MsEz4J43xSxuLXseMFpHQhcFd+sdLUeoKUuwyGuY3EVRjs/S7tb6joqYuVFVW6tloq2F0M8Rw5p+o7QehVjxMyOQuHB9xccDaFeZHhwkuaPOiIpZsQiIgCIiAIiIAiIgCy1rnODWtLnOOAAOJPYsKfbJNPCqq3XyqjzDTu3acHk6Tq7/b9T3KVh4s8u5VQ6/Rd54ZF8aK3OXQlez3S0dit4qaqNpuU7fiOPOJp/QPv2nwUqRF0vHx68etV1rRIpl1srpuc+bCIo9q/Vdv09DuSfHrXtzHTtPHH7nHoPU9F9uvrog52PRI+V1TtkowWrN/LJHFG6SV7Y2NGXOc4AAd5K0MerrPU3SK222SW4VEhx8BmWNA5uLjgYHdlVBqHUF0vk2/cKkujByyFvCNngPuclWbsx0+LVaBXVMeK2saHHPNkfNrfPmfLsVI2v2unTB/08dO5vn+3/ANNhk4UMOnftesnySJeiIuX22zum7LHrJ8Wyvt6hEUH1pruC3OkoLRuVFY0lr5TxjiPUfxO9B6LKmmd0t2CPfHxrMie5WtWTocllV/ovaBHVGOgvrmQznDWVIGGPPQOH6T38vBWAv0BiZlOXXv1PX1XmTMjHsoluzQWCMrKL3srhbBwmtU+aPAj1bqq1W+7PttzdLQytALHyszHI08nBwzw8ccit1BNDUQtmglZLG8Za9jg4HzCj+0XT4vllc+Bma6lBfARzcP1M8+neAqjsd6udlqPbW6qfFkgvjPFj+5zf+lcj252aWHc1U+D4rX0+RsKdl15VW9TLSS5p8vz9z6ARRnR2r6K/sEDgKavDcuhJ4OxzLD1HdzHqpMqlZXKuW7JaM091M6ZuFi0YUd1xpqHUFtO41jK+FpMEp4Z/gPcfQ8e1SJF8rslXJSjzQptnTNTg9Gj5xmikhmfDNG6OSNxa9jhgtI4EFcVY21zT4aW3+lZgOIZVgdvJr/sfJVyrXj3q+tTRfcPKjlVKyPz8wiIvclBERAEREAREQHOmhlqKiOnhbvSyvDGDtJOAvoSy2+K1Wmmt8AAZBGG5H6j1PmclVLsnoPxmrWTubllHG6Y9zj7rfUn5K5lc+zOMo1yvfN8F5L+fQrm2rtZqpdOIRFgkAZJAA5k9FaDRmi1tqGHT1odP7r6uXLKaM9XfuPcOZ8h1VH1lTUVlVJVVUz5p5Xbz3uPElbbW96dfNQz1Qd/l2H2VOM8NwHgfPn5rSLne2NovMuai/wDCPL3/ADoW/Z2GsevV/qfP2N5oW0i8ampaaRm9Aw+1mHQsbxx5nA81eagGxmg9nba25Ob708ghYf4W8T6n0VgKibSu37t3oit7ayPi5Lj0jw9/zwCIvBqC5RWiz1NxlwRCzLWk433cmt8zha+MXJpI1MIuclGPNkS2n6pdQRmz26YtqpG5nkaeMTCPyjscfQeKqtdtXUTVdVLVVDy+WV5e9x6knJXUrZi48aIbq59S/YOHHEqUFz6vvYVm7LNVOmLbDcpi6QDFJI88XAf+mT1PZ3cOxVkuUUj4pWyxPLHscHNcOYI4graYObPDuVkPmu9GeVjRyK3CR9IotVpO7tvlhprgN0SOG7M1v6ZBwcPv5rarplVkbYKceT4lLnBwk4y5oKkdpVpFq1RN7JgbT1Q9vEByGfzDydn5hXcoPtjoPxGnYa9rcvpJhk9jH8D67q1G3sZX4jkucePv9DYbLu+HkJdHw9ip4JpYJ2TwSPjljcHMe04LSOoKunQWpGX+14mc0V8AAnaOG92PA7D6HyVJrZ6Xu0lkvdPcGZLGndlbn8zDwcPv4gLmWbiq+vhzXI3e0sFZVXD9S5e3zL9RcYpGSxtlieHseA5rhyIPEFclVijHRX0sNdQz0dQ3ehnYWPHcV8+3KkloLhUUU4+LBI6N3eQefnzX0Sqk2wUH4fUMNc1uGVcIye17OB9N1bXZVu7Y631N9sHI3bnU+T9V/BCkRFYC2hERAEREAREQFo7E6bdt9xrC3/UmZEDw5Nbk+rlYSh2yCNrNIb7c5kqpC7j2YH0CmK6TseG5hVrw1/fiUzaEt7Jm/H0C0G0GvdbtI100bt2SRghYe95x9MrfqBbapS2xUMOBiSqJJ7N1h/qvTadrqxLJrnp68DHCrVmRCL7yqFlFh3BpPcuZF1L00BTfhdHW2Mtw58PtXcubiXfcLerx2WJkNnooY87jKaMDJzw3QvYqdbLem33s5zfPftlLvbCr3bPXllHQ2xh/1XumkHc3g31J+SsJVBtelL9WiMgARUsYB7c7x+6l7NhvZC16cSfsatTy469NWQ5ERWYu4REQFjbFK8ie4Wtx91zW1DB2Ee676t+Ss1UpsrlMetqRoAPtI5WHu9wn7K61f+ztrsw0n/5bX3+5VNr1qORquq1+32C1eraX8bpi5U2CS+meWgY5gZHPvC2i4VEbZYJIn53Xsc04PQjC3FsFZXKD6rQ10JbslLuPm4HIz2rKYxwHIcEXKC+F07MK812kKZrzl9M51OfBvFvoR8lJ1XWxSUmmukGBgSRvz4hwx6KxVVM2G5fJL814lB2lWq8qcV36/vxCg+2Sm9pp6mqgMmCpAJ4cA5pH1AU4UY2oxtk0VWF2cxvje3j13wPuV8w5bt8H4nzZ89zKrfivrwKWREVsL+EREAREQBERAXFsgkY/R4Y05LKmUOHZnB+hUxVfbFKnetdxpM/6c7ZAMdHNxz/2qwV0nZE9/Crfhp+3Apm0I7uTNeIUC21ROdY6CYEbrKogjrxYcfRT1R3aNQG4aPrY2N3pIWidg72HJ9MrPalTtxLIru9OJjhTVeRCT7yjlh35SO4rKLmZdT6Fs8jJbRRSxnLH08Zae0boXrWj0HU/itH2yXOS2ARnhji0lv2W8VOtjuza7mc4vhuWyj3NhU/teiczV2+SMSUsZGOmMj7K4FXW2ihLoLfc2t4Mc6CQ+PvN+jlL2bNRyFr1NjsWxQy0n11RWiIisxdgiIgJRssidJrajcCB7Nkrzns3CPurrVX7FaAurK+5ub7sbBAw95O8fQD5q0FfuztThh6vq2/t9iqbXmpZGi6JL7/cLhM9scMkjzhrGlzj2ADJXNazVNT+D01cqnODHTPwcZ4kYHDxK3Vs1CDk+i1NbCO9JR7z5/zkkjkeIRYAwAOzgsrk5fSy9ikThT3WbI3S+JmOuQHH7qxVFdllCaPSMMj24fVPdOfA8G+g9VKlVM2anfJr804FC2nYrMucl36ftwCjG1CRjNFVoccF7o2t7zvg/YqTqEbY6n2Wm6enB4z1TenRoJ8uOF8xI718F4mGz472VWvFfTiVMiIrYdACIiAIiIAiIgJhsjr/AMJqsUznAMrInR8f3D3m/Q/NXGvnGjqJaSrhqoHFssLxIwg9Qcr6EtVbDcrbT18BBjnjDxjpnmPI5Hkrp2ZyVKqVL5rj8n/PqVvbVOlisXU9Sw5rXNLXNDmkYIPUdiyis5pCg9YWd9jv9RQkfCz7SA9sZ/L8uXktQrw17pxmoLTiINbXQAup3nr2sPcfQqkp4Zaed8E8b4pY3Fr2OGC0jmCFzna+z5Yd70X+L5e3yLhs/LWRXx/UufuWhsar/a2mrtznDep5faMHXdeOPqPVT1Ufs+uotOp6aWR+7TzfAmJPANdyJ8Dgq8FRdpVfDub6PiVnbWP8LJcukuPuFrdS2tl5sdVbnbodKz4bjya8cWn5/dbJFBjJxakuaNXCbhJSjzR85TxSQTyQTMLJI3Fj2nmCDghcFZu1LS7pw6+2+IulaP8ANRtGS4AfnHeOR7uPQqslbMbIjfBSRfsLLhlVKcfn4MLLWuc4Na0uc4gADmSeQWFY2yrSznyMv9wiIY3jRscPzH/3PAdO3n2LZYWHPLuVUPn4LvM8nIjj1uciaaMs/wDgenqehcG+3x7ScjrIefy4DyW5RF0yqqNUFXHkuBS7JuyTlLmwoVthr/w2mo6JrgH1kwaR/A33j67qmqpXahdhc9USRRP3oKMewZg8C7m8/Ph5LVbdyVRiSXWXD3+hO2XT8XIT6LiRZbDTtrmvN5p7dDw9q733ftYOLj8vsvBGx0j2sY1znuIDWtGSSeQAVzbPNNCxW4z1TB/iFQAZf/jb0Z9z3+C5lmZKor16vkb7aObHFqb/APT5fngSWCKOCCOCFgZFG0MY0dGgYA+S7ERVUojeoVT7Yq8T36noGuBbSw5cOxz+P0DVadXUQ0lLLVVDwyKJhe9x6ADJXz9dq6W5XOpr5s788heRnlnkPIYHktrsqresc+43uwcffudr5R9X/B5URFYC3BERAEREAREQBWJsh1AIpnWCqfhkri+lJ6O/Uzz5jvz2qu1yikfFKyWN5Y9jg5rgeII5FS8LLliXK2PT6oj5OPHIrcGfSKKN6D1LFqC2ASvY24QjE8f7v4wOw+h8lJF0ui+F9asreqZTLapVTcJLigoxrTR9FqBpqI3CmuDW4bMB7rwOQeOvjzHfyUnRfMjHryIOuxapiq2dUt6D0Z89Xqz3Gz1Jp7jSvhcThrjxY/8AldyKtjZvfxebKIJ3g1tIAyXPN7eTX/Y9471J6umpquB0FVBFPE7myRocD5FR+l0Zbbddo7laJqihlYcOjDt+N7TzaQ7iAe4qjbX7I22wf9O9e7Xg/b0NjlZleZTuWLSS5Pp+MkaIi5jZXOqbhNaNcGivBV9rTQLKl0lfYmtjmJLpKXOGvPUs/ae7ke5WCizovnTLegyRjZVuNPfrf8lcaL2fEFldqBnLDmUefV5//Pz7FZIAAAAAA4ABByWV37CwacOG5UvN9WTMjJsyJb02ERYKlTnGEXKT0SI5HtfX9thsb5Inj8bPmOmb2Hq7wA9cKmbVba+7Vf4egppamUn3sDg3vceQ8SrjumkqG73d1xu89RV4G7FAHbkcbezhxPbnK3VDR0lDTino6aKniHJkbQ0f381yXbvaWGXc/grWK4L3+ZsaNp1YlW7UtZPm+nuRrRWjKWx7lbVObU3HHB36IsjiG9p/i+WFLURU+22dst6b1Zp777L579j1YRFo9Zahp9P2t0xLX1UgIp4SeLj2n+EdfkvkISskox5sxqqlbNQgtWyLbXL+GRNsFK/334fVEdBzazz5nux2qtF2VU81VUyVNRI6SaVxe955uJ5ldateNQqK1BF9wsWOLSq18/MIiL3JYREQBERAEREAREQHottdVW6uiraKZ0M8Ry1w+h7QeoV1aM1TR6howMshrmD4tPnj/M3tb9Oqo1c6eaamnZPTyviljO8x7HYLT3FbPZu1LMGfDjF81914kHNwoZUePBrqfSCKutJ7RY5Ayl1ABHJyFUxvun+cDl4jh3BWDBNFUQtmglZLE8Za9jg5p8CFfcTOoy471T+XVFWyMWzHlpNHYiIpZHMEZXFc1gjKqnaHsxXtRfFqe7auvR+fv69MJw3jiiEEIuTZmBkYNvwsiDi/zk+vyI7TT4nIcllYHJC5d6y82jDq+LfJRXj9u/5EttLmDwXEnKHjzRcn7RdqLNp/9NP+Nf1l5+Hh+/hHnZvcEERFUTyCLhLIyKN0kj2sY0Zc5xwAO8nkoJqvaFTUwfS2MNqZuRqHD4bf5R+o+nivamiy6WkEScbFtyZbta1JHqzUdFp+iMkzhJUuHwacO9557T2N71St4uVZdrhJXV0pkmf5Bo6NA6Adi6q2qqK2qkqquZ800hy97zkn/vYulWLEw44615vvLjs/Z0MSOvOT6+wREU02QREQBERAEWAQQCDkHiFlAEREAREQBERAF7rReLpaJN+3V01Pk5LWnLXeLTwK8KLKE5QlvRejMZRjJaSWqLDtO0+pYGsultjm7ZKd24fHdOR6hSai2gaZqQN+rlpXHHCaEjHmMhUsi3NHaDMqWjal5r20NdbsnHnxS08i/INTaenBMd6oCAcHMwb9cLm/UNhYwuderfgDJxUNP0KoA8eawpi7T3acYL6kf+yV/wCzLxqtcaXp25N1ZMcZAhY55PpjKj902nUbMttttmnPHD53bjfkMn6Kr0Wvzds3ZkHXZGOnlr66ntDY+NH9Wr8/4LNtm06B+G3O2yRHq+nfvD/icH1K39JrfTFQP/JthOM4mjcz7YVJoq9mYv8AWT+JbJt+evrqYXbExrHqtV5P31L8j1FYZGB7bzQbpGRmdo9DxXGfUmn4WB0l6oACccJg76ZVCooX9or/ANmRv+PVa/rf0Lorde6Zps7ta+pcM8IInOz5nAUcum06Q7zLXbGs7JKh+T/xb/VV0i969mUQ5rXzJVWxMWvi035v20Njeb5drw7NxrpZm5yI84YPBo4LXIinRjGK0itDaQhGC3YrRBERZGYREQBERAEREB57fJ7Whhk55YM+I4L0LUaan36d9OTxYd4eB/v9Vt1jB6xTD4MIiLIBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAF11Mgip5JT+hpK7FrNRT+zoxED70px5Dn9ljJ6LULizR2+pNLVsmHIHDh2jqpaxzXsD2nLXDIPaFCluLDcBGRSzH3SfcPYexR6Z6PRmcl1N+iIpRgEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAERYQAkAEk4AUUutV+LrHSAncHus8Fsb9cBh1JCTnlIR9Fo1GunrwRnFdQiIvAzNzarvuAQ1biW/pk548VvWkOAc0gg8iDzUJXpo66opD8J/u9WniCvaF2nBmDj3EuRaqlvVPIAJmuid28wthDUQTD4U0b/BykKafIwaaO1ERZAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIuuWaGIZllYz+Zy8FVeqWPIiDpnd3AfNYuSXMJNmyJABJIAHatLdbuMGGjdx6yD7f1WurbhU1fCR+GfsbwH915F4Tu14IzUe8E5OSiIvAzP/Z" type="image/png">
<title>LinkUp — Create Account</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* Material Icons Round - multiple CDN fallbacks for localhost */
@font-face {
  font-family: 'Material Icons Round';
  font-style: normal;
  font-weight: 400;
  src: url(https://fonts.gstatic.com/s/materialiconsround/v108/LDItaoyNOAY6Uewc665JcIzCKsKc_M9q.woff2) format('woff2');
}
@font-face {
  font-family: 'Material Icons Round';
  font-style: normal;
  font-weight: 400;
  src: url(https://cdn.jsdelivr.net/npm/material-icons@1.13.12/iconfont/round.woff2) format('woff2');
}
.material-icons-round {
  font-family: 'Material Icons Round';
  font-weight: normal;
  font-style: normal;
  font-size: 24px;
  line-height: 1;
  letter-spacing: normal;
  text-transform: none;
  display: inline-block;
  white-space: nowrap;
  direction: ltr;
  -webkit-font-smoothing: antialiased;
  font-feature-settings: 'liga';
}
</style>

<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: { sans: ['Inter', 'sans-serif'] },
      animation: {
        'fade-up': 'fadeUp 0.5s ease both',
        'fade-in': 'fadeIn 0.3s ease both',
      },
      keyframes: {
        fadeUp: { '0%': { opacity:'0', transform:'translateY(24px)' }, '100%': { opacity:'1', transform:'translateY(0)' } },
        fadeIn: { '0%': { opacity:'0' }, '100%': { opacity:'1' } },
      }
    }
  }
}
</script>
<style>
  body { font-family: 'Inter', sans-serif; }
  .input-field {
    width: 100%;
    padding: 12px 16px 12px 44px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    color: #1e293b;
    background: #f8fafc;
    outline: none;
    transition: all 0.2s;
  }
  .input-field:focus {
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
  }
  .input-field.error { border-color: #ef4444; }
  .input-field.success { border-color: #22c55e; }
  .input-field::placeholder { color: #94a3b8; }
  .btn-primary {
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 14px rgba(37,99,235,0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,0.45); }
  .btn-primary:active { transform: translateY(0); }
  .card { position: relative; z-index: 1; backdrop-filter: blur(2px);
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.8);
    box-shadow: 0 4px 6px rgba(0,0,0,0.03), 0 20px 40px rgba(0,0,0,0.08);
  }
  .bg-page { min-height:100vh; background: radial-gradient(ellipse at 50% 0%, #1a2a4a 0%, #0d1b2e 40%, #07111f 100%); }
  .strength-bar { height: 4px; border-radius: 2px; flex: 1; background: #e2e8f0; transition: background 0.3s; }
  .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; }
  .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
  .req-item { display: flex; align-items: center; gap: 6px; font-size: 11px; color: #94a3b8; transition: color 0.2s; }
  .req-item.met { color: #22c55e; }
  .req-item .material-icons-round { font-size: 13px; }

  
    20% {transform:translate(30px,-40px) scale(1.05);}
    40% {transform:translate(-20px,28px) scale(0.97);}
    60% {transform:translate(38px,18px) scale(1.03);}
    80% {transform:translate(-28px,-18px) scale(1.06);}
    100%{transform:translate(0,0) scale(1);}
  }

  
  body { background: radial-gradient(ellipse at 50% 0%, #1a2a4a 0%, #0d1b2e 40%, #07111f 100%); }

  /* ── NEON GLOW ── */
  body { position: relative; }
  body::after {
    content: '';
    position: fixed; inset: 0;
    background: repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(255,255,255,.012) 2px,rgba(255,255,255,.012) 4px);
    pointer-events: none; z-index: 0;
  }
  .card {
    position: relative; z-index: 1;
    box-shadow:
      0 0 0 1px rgba(59,130,246,0.25),
      0 0 30px rgba(59,130,246,0.2),
      0 0 60px rgba(79,70,229,0.12),
      0 20px 40px rgba(0,0,0,0.4) !important;
    animation: cardGlow 4s ease-in-out infinite;
  }
  @keyframes cardGlow {
    0%,100% { box-shadow: 0 0 0 1px rgba(59,130,246,0.25), 0 0 30px rgba(59,130,246,0.2), 0 0 60px rgba(79,70,229,0.12), 0 20px 40px rgba(0,0,0,0.4); }
    50%      { box-shadow: 0 0 0 1.5px rgba(99,102,241,0.45), 0 0 50px rgba(59,130,246,0.35), 0 0 90px rgba(79,70,229,0.22), 0 20px 40px rgba(0,0,0,0.4); }
  }
  /* Left indigo panel */
  .hidden.lg\:flex {
    box-shadow:
      0 0 40px rgba(99,102,241,0.45),
      0 0 90px rgba(79,70,229,0.3),
      inset 0 1px 0 rgba(255,255,255,0.1) !important;
    animation: leftGlow 4s ease-in-out infinite;
  }
  @keyframes leftGlow {
    0%,100% { box-shadow: 0 0 40px rgba(99,102,241,0.4),  0 0 80px rgba(79,70,229,0.25); }
    50%      { box-shadow: 0 0 65px rgba(99,102,241,0.65), 0 0 120px rgba(79,70,229,0.42); }
  }
  .btn-primary {
    box-shadow: 0 0 14px rgba(37,99,235,0.5), 0 0 28px rgba(79,70,229,0.25) !important;
    animation: regBtnGlow 3s ease-in-out infinite;
  }
  @keyframes regBtnGlow {
    0%,100% { box-shadow: 0 4px 14px rgba(37,99,235,0.45), 0 0 24px rgba(79,70,229,0.2); }
    50%      { box-shadow: 0 4px 22px rgba(37,99,235,0.7),  0 0 44px rgba(79,70,229,0.38); }
  }

</style>
</head>

<body class="bg-page flex items-center justify-center px-4 py-10">

<!-- LEFT PANEL -->
<div class="hidden lg:flex flex-col justify-between w-[420px] min-h-[600px] bg-gradient-to-br from-indigo-600 to-blue-700 rounded-2xl p-10 mr-6 text-white shadow-2xl animate-fade-up">
  <div>
    <div class="flex items-center gap-3 mb-10">
      <img src="data:image/png;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAUDBAQEAwUEBAQFBQUGBwwIBwcHBw8LCwkMEQ8SEhEPERETFhwXExQaFRERGCEYGh0dHx8fExciJCIeJBweHx7/2wBDAQUFBQcGBw4ICA4eFBEUHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh7/wAARCAEAAQADASIAAhEBAxEB/8QAHAABAAICAwEAAAAAAAAAAAAAAAYHAQUCAwQI/8QAPxAAAQMDAQUFBgQEBgEFAAAAAQACAwQFEQYHEiExQVFhcYGhEyIjkbHBFDJCUmJy0eEVJDOCkvA1Q1NjosL/xAAcAQEAAgMBAQEAAAAAAAAAAAAABAYCBQcDAQj/xAA0EQACAgEBBQYFAwQDAQAAAAAAAQIDBBEFEiExQQZRYXGx0ROBocHwMpHhFBUiUhYjQvH/2gAMAwEAAhEDEQA/APjJERAF30tLPVO3YYy7tPQea99qtTpwJqkOZH0byLv6Bb+NjI2BjGta0cgBgL2hU3xZi5aGppbHE0A1Ehef2t4D5rYQ0VJF+SnjBHUjJ9V6EUhQiuSMG2zDQGjDQAOwBZRFkfAiIgCIiAIiIAiIgCIiAIiIAiIgCIiALBAIwQCD0KyiA6JqOllHxKeM9+7g+i19VY4X8aeR0Z7HcQtuixcIvmgm0RCro6ildiaMgdHDiD5rzqava17S17Q5p5gjIK0V1tBjBmpQXN6x8yPBR50tcUZqXeadEReJmFtbHbxO4VEw+G0+6P3H+i8NDTuqapkI/UeJ7B1Kl0bGxxtjYMNaMAdy9qobz1ZjJ6cDkiIpR5hERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAaG/W8MJq4R7pPvt7O9aZTZwDmlrgCCMEHqolcqY0lW+Lju82E9Qot0NHqjOL6G201T7sL6gji47rfAc/8AvctwvPbo/ZUEMeMEMBPieK9CkQWkUjB8WERFkAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgC1Wo6f2lIJwPejPHwP91tV1VUftqaWL9zSFjJarQJ6M7GgNaGjkBgLKIsgEREAREQBERAERem3UFbcZ/YUFJNUyftjYTjx6DzX2MXJ6Jas+NpLVnmRTq07NLrOGvuFXT0bTzY34j8eXAfNSWh2bafgANQ+sqnDGd6TcB8mj7rb0bCzbVru6efD+foa+zamNXw118ioEwexXnDovS8QIFngfk5+I5zvqVyfo/TDmlpslIMjGQCD5HKmLsxk6fqj9fYj/AN6p/wBX9PcopFc9Xs90zM3EdNUU5xjMU7vnh2VH7rswcMutl0B54jqWY/8As3+ig5excjEg7LGt1dddPXQ9obXxpc3p5lcIrEtmzCY4dc7myMdWU7N4/wDJ3D0UgpNn2moR8SCoqTjGZZz9G4VfysuGLN12JqS6aaeuhhbtrFremrfkvfQpvBRXlHo/TDGBgstK7A5u3iT4knisTaN0xK3dNnp2cc5jLmn5gqJ/dqu5/T3I/wDyCjX9L+nuUcit+t2daenDjB+LpXHONyXeA8nA/VRy67NLjDvPt1dBVN6MlHs3/PiPovevaNE+unmSats4lnDe08/zQgaL13O23C2TeyuFHNTP6e0bgHwPI+S8impqS1Rs4yUlrF6oIiL6ZBERAEREAREQBERAEREAREQBZjY+R7Y42ue9xDWtaMkk8gAuyjpqisqo6WlhfNPK7dYxo4uKubQ+kaWwU7aidrJ7k4e/LzEef0s7u/mVstnbNtzp6R4RXN/nUhZmbDFjq+L6IjOktnL5Ayr1AXRt4EUjD7x/nPTwHHvVj0NHS0NM2mo6eKnhbyZG3A/uu9FfMPZ9GHHStce/qyrZGXbkPWb+XQIiKaRgsE4QnC4niqx2g7S1bKXw4LesfTovF+3XwMJzUQTlERckztpZOfZ8TIm2/ovJdCO5NvichyWC3sWRyWV3bN2fjZ1Xw8iCkvTyfNEppPmcPFFyIyFxPBcl7Q9mLdlv4tb3q316rz9/Qjzhu8QiIqqeZ1VVPBV07qephjmhd+ZkjQ5p8iq91Xs7aQ+qsDsHmaR7uH+xx+h+asdF70ZFlD1gyVjZl2NLWt/LofOU8MsEz4J43xSxuLXseMFpHQhcFd+sdLUeoKUuwyGuY3EVRjs/S7tb6joqYuVFVW6tloq2F0M8Rw5p+o7QehVjxMyOQuHB9xccDaFeZHhwkuaPOiIpZsQiIgCIiAIiIAiIgCy1rnODWtLnOOAAOJPYsKfbJNPCqq3XyqjzDTu3acHk6Tq7/b9T3KVh4s8u5VQ6/Rd54ZF8aK3OXQlez3S0dit4qaqNpuU7fiOPOJp/QPv2nwUqRF0vHx68etV1rRIpl1srpuc+bCIo9q/Vdv09DuSfHrXtzHTtPHH7nHoPU9F9uvrog52PRI+V1TtkowWrN/LJHFG6SV7Y2NGXOc4AAd5K0MerrPU3SK222SW4VEhx8BmWNA5uLjgYHdlVBqHUF0vk2/cKkujByyFvCNngPuclWbsx0+LVaBXVMeK2saHHPNkfNrfPmfLsVI2v2unTB/08dO5vn+3/ANNhk4UMOnftesnySJeiIuX22zum7LHrJ8Wyvt6hEUH1pruC3OkoLRuVFY0lr5TxjiPUfxO9B6LKmmd0t2CPfHxrMie5WtWTocllV/ovaBHVGOgvrmQznDWVIGGPPQOH6T38vBWAv0BiZlOXXv1PX1XmTMjHsoluzQWCMrKL3srhbBwmtU+aPAj1bqq1W+7PttzdLQytALHyszHI08nBwzw8ccit1BNDUQtmglZLG8Za9jg4HzCj+0XT4vllc+Bma6lBfARzcP1M8+neAqjsd6udlqPbW6qfFkgvjPFj+5zf+lcj252aWHc1U+D4rX0+RsKdl15VW9TLSS5p8vz9z6ARRnR2r6K/sEDgKavDcuhJ4OxzLD1HdzHqpMqlZXKuW7JaM091M6ZuFi0YUd1xpqHUFtO41jK+FpMEp4Z/gPcfQ8e1SJF8rslXJSjzQptnTNTg9Gj5xmikhmfDNG6OSNxa9jhgtI4EFcVY21zT4aW3+lZgOIZVgdvJr/sfJVyrXj3q+tTRfcPKjlVKyPz8wiIvclBERAEREAREQHOmhlqKiOnhbvSyvDGDtJOAvoSy2+K1Wmmt8AAZBGG5H6j1PmclVLsnoPxmrWTubllHG6Y9zj7rfUn5K5lc+zOMo1yvfN8F5L+fQrm2rtZqpdOIRFgkAZJAA5k9FaDRmi1tqGHT1odP7r6uXLKaM9XfuPcOZ8h1VH1lTUVlVJVVUz5p5Xbz3uPElbbW96dfNQz1Qd/l2H2VOM8NwHgfPn5rSLne2NovMuai/wDCPL3/ADoW/Z2GsevV/qfP2N5oW0i8ampaaRm9Aw+1mHQsbxx5nA81eagGxmg9nba25Ob708ghYf4W8T6n0VgKibSu37t3oit7ayPi5Lj0jw9/zwCIvBqC5RWiz1NxlwRCzLWk433cmt8zha+MXJpI1MIuclGPNkS2n6pdQRmz26YtqpG5nkaeMTCPyjscfQeKqtdtXUTVdVLVVDy+WV5e9x6knJXUrZi48aIbq59S/YOHHEqUFz6vvYVm7LNVOmLbDcpi6QDFJI88XAf+mT1PZ3cOxVkuUUj4pWyxPLHscHNcOYI4graYObPDuVkPmu9GeVjRyK3CR9IotVpO7tvlhprgN0SOG7M1v6ZBwcPv5rarplVkbYKceT4lLnBwk4y5oKkdpVpFq1RN7JgbT1Q9vEByGfzDydn5hXcoPtjoPxGnYa9rcvpJhk9jH8D67q1G3sZX4jkucePv9DYbLu+HkJdHw9ip4JpYJ2TwSPjljcHMe04LSOoKunQWpGX+14mc0V8AAnaOG92PA7D6HyVJrZ6Xu0lkvdPcGZLGndlbn8zDwcPv4gLmWbiq+vhzXI3e0sFZVXD9S5e3zL9RcYpGSxtlieHseA5rhyIPEFclVijHRX0sNdQz0dQ3ehnYWPHcV8+3KkloLhUUU4+LBI6N3eQefnzX0Sqk2wUH4fUMNc1uGVcIye17OB9N1bXZVu7Y631N9sHI3bnU+T9V/BCkRFYC2hERAEREAREQFo7E6bdt9xrC3/UmZEDw5Nbk+rlYSh2yCNrNIb7c5kqpC7j2YH0CmK6TseG5hVrw1/fiUzaEt7Jm/H0C0G0GvdbtI100bt2SRghYe95x9MrfqBbapS2xUMOBiSqJJ7N1h/qvTadrqxLJrnp68DHCrVmRCL7yqFlFh3BpPcuZF1L00BTfhdHW2Mtw58PtXcubiXfcLerx2WJkNnooY87jKaMDJzw3QvYqdbLem33s5zfPftlLvbCr3bPXllHQ2xh/1XumkHc3g31J+SsJVBtelL9WiMgARUsYB7c7x+6l7NhvZC16cSfsatTy469NWQ5ERWYu4REQFjbFK8ie4Wtx91zW1DB2Ee676t+Ss1UpsrlMetqRoAPtI5WHu9wn7K61f+ztrsw0n/5bX3+5VNr1qORquq1+32C1eraX8bpi5U2CS+meWgY5gZHPvC2i4VEbZYJIn53Xsc04PQjC3FsFZXKD6rQ10JbslLuPm4HIz2rKYxwHIcEXKC+F07MK812kKZrzl9M51OfBvFvoR8lJ1XWxSUmmukGBgSRvz4hwx6KxVVM2G5fJL814lB2lWq8qcV36/vxCg+2Sm9pp6mqgMmCpAJ4cA5pH1AU4UY2oxtk0VWF2cxvje3j13wPuV8w5bt8H4nzZ89zKrfivrwKWREVsL+EREAREQBERAXFsgkY/R4Y05LKmUOHZnB+hUxVfbFKnetdxpM/6c7ZAMdHNxz/2qwV0nZE9/Crfhp+3Apm0I7uTNeIUC21ROdY6CYEbrKogjrxYcfRT1R3aNQG4aPrY2N3pIWidg72HJ9MrPalTtxLIru9OJjhTVeRCT7yjlh35SO4rKLmZdT6Fs8jJbRRSxnLH08Zae0boXrWj0HU/itH2yXOS2ARnhji0lv2W8VOtjuza7mc4vhuWyj3NhU/teiczV2+SMSUsZGOmMj7K4FXW2ihLoLfc2t4Mc6CQ+PvN+jlL2bNRyFr1NjsWxQy0n11RWiIisxdgiIgJRssidJrajcCB7Nkrzns3CPurrVX7FaAurK+5ub7sbBAw95O8fQD5q0FfuztThh6vq2/t9iqbXmpZGi6JL7/cLhM9scMkjzhrGlzj2ADJXNazVNT+D01cqnODHTPwcZ4kYHDxK3Vs1CDk+i1NbCO9JR7z5/zkkjkeIRYAwAOzgsrk5fSy9ikThT3WbI3S+JmOuQHH7qxVFdllCaPSMMj24fVPdOfA8G+g9VKlVM2anfJr804FC2nYrMucl36ftwCjG1CRjNFVoccF7o2t7zvg/YqTqEbY6n2Wm6enB4z1TenRoJ8uOF8xI718F4mGz472VWvFfTiVMiIrYdACIiAIiIAiIgJhsjr/AMJqsUznAMrInR8f3D3m/Q/NXGvnGjqJaSrhqoHFssLxIwg9Qcr6EtVbDcrbT18BBjnjDxjpnmPI5Hkrp2ZyVKqVL5rj8n/PqVvbVOlisXU9Sw5rXNLXNDmkYIPUdiyis5pCg9YWd9jv9RQkfCz7SA9sZ/L8uXktQrw17pxmoLTiINbXQAup3nr2sPcfQqkp4Zaed8E8b4pY3Fr2OGC0jmCFzna+z5Yd70X+L5e3yLhs/LWRXx/UufuWhsar/a2mrtznDep5faMHXdeOPqPVT1Ufs+uotOp6aWR+7TzfAmJPANdyJ8Dgq8FRdpVfDub6PiVnbWP8LJcukuPuFrdS2tl5sdVbnbodKz4bjya8cWn5/dbJFBjJxakuaNXCbhJSjzR85TxSQTyQTMLJI3Fj2nmCDghcFZu1LS7pw6+2+IulaP8ANRtGS4AfnHeOR7uPQqslbMbIjfBSRfsLLhlVKcfn4MLLWuc4Na0uc4gADmSeQWFY2yrSznyMv9wiIY3jRscPzH/3PAdO3n2LZYWHPLuVUPn4LvM8nIjj1uciaaMs/wDgenqehcG+3x7ScjrIefy4DyW5RF0yqqNUFXHkuBS7JuyTlLmwoVthr/w2mo6JrgH1kwaR/A33j67qmqpXahdhc9USRRP3oKMewZg8C7m8/Ph5LVbdyVRiSXWXD3+hO2XT8XIT6LiRZbDTtrmvN5p7dDw9q733ftYOLj8vsvBGx0j2sY1znuIDWtGSSeQAVzbPNNCxW4z1TB/iFQAZf/jb0Z9z3+C5lmZKor16vkb7aObHFqb/APT5fngSWCKOCCOCFgZFG0MY0dGgYA+S7ERVUojeoVT7Yq8T36noGuBbSw5cOxz+P0DVadXUQ0lLLVVDwyKJhe9x6ADJXz9dq6W5XOpr5s788heRnlnkPIYHktrsqresc+43uwcffudr5R9X/B5URFYC3BERAEREAREQBWJsh1AIpnWCqfhkri+lJ6O/Uzz5jvz2qu1yikfFKyWN5Y9jg5rgeII5FS8LLliXK2PT6oj5OPHIrcGfSKKN6D1LFqC2ASvY24QjE8f7v4wOw+h8lJF0ui+F9asreqZTLapVTcJLigoxrTR9FqBpqI3CmuDW4bMB7rwOQeOvjzHfyUnRfMjHryIOuxapiq2dUt6D0Z89Xqz3Gz1Jp7jSvhcThrjxY/8AldyKtjZvfxebKIJ3g1tIAyXPN7eTX/Y9471J6umpquB0FVBFPE7myRocD5FR+l0Zbbddo7laJqihlYcOjDt+N7TzaQ7iAe4qjbX7I22wf9O9e7Xg/b0NjlZleZTuWLSS5Pp+MkaIi5jZXOqbhNaNcGivBV9rTQLKl0lfYmtjmJLpKXOGvPUs/ae7ke5WCizovnTLegyRjZVuNPfrf8lcaL2fEFldqBnLDmUefV5//Pz7FZIAAAAAA4ABByWV37CwacOG5UvN9WTMjJsyJb02ERYKlTnGEXKT0SI5HtfX9thsb5Inj8bPmOmb2Hq7wA9cKmbVba+7Vf4egppamUn3sDg3vceQ8SrjumkqG73d1xu89RV4G7FAHbkcbezhxPbnK3VDR0lDTino6aKniHJkbQ0f381yXbvaWGXc/grWK4L3+ZsaNp1YlW7UtZPm+nuRrRWjKWx7lbVObU3HHB36IsjiG9p/i+WFLURU+22dst6b1Zp777L579j1YRFo9Zahp9P2t0xLX1UgIp4SeLj2n+EdfkvkISskox5sxqqlbNQgtWyLbXL+GRNsFK/334fVEdBzazz5nux2qtF2VU81VUyVNRI6SaVxe955uJ5ldateNQqK1BF9wsWOLSq18/MIiL3JYREQBERAEREAREQHottdVW6uiraKZ0M8Ry1w+h7QeoV1aM1TR6howMshrmD4tPnj/M3tb9Oqo1c6eaamnZPTyviljO8x7HYLT3FbPZu1LMGfDjF81914kHNwoZUePBrqfSCKutJ7RY5Ayl1ABHJyFUxvun+cDl4jh3BWDBNFUQtmglZLE8Za9jg5p8CFfcTOoy471T+XVFWyMWzHlpNHYiIpZHMEZXFc1gjKqnaHsxXtRfFqe7auvR+fv69MJw3jiiEEIuTZmBkYNvwsiDi/zk+vyI7TT4nIcllYHJC5d6y82jDq+LfJRXj9u/5EttLmDwXEnKHjzRcn7RdqLNp/9NP+Nf1l5+Hh+/hHnZvcEERFUTyCLhLIyKN0kj2sY0Zc5xwAO8nkoJqvaFTUwfS2MNqZuRqHD4bf5R+o+nivamiy6WkEScbFtyZbta1JHqzUdFp+iMkzhJUuHwacO9557T2N71St4uVZdrhJXV0pkmf5Bo6NA6Adi6q2qqK2qkqquZ800hy97zkn/vYulWLEw44615vvLjs/Z0MSOvOT6+wREU02QREQBERAEWAQQCDkHiFlAEREAREQBERAF7rReLpaJN+3V01Pk5LWnLXeLTwK8KLKE5QlvRejMZRjJaSWqLDtO0+pYGsultjm7ZKd24fHdOR6hSai2gaZqQN+rlpXHHCaEjHmMhUsi3NHaDMqWjal5r20NdbsnHnxS08i/INTaenBMd6oCAcHMwb9cLm/UNhYwuderfgDJxUNP0KoA8eawpi7T3acYL6kf+yV/wCzLxqtcaXp25N1ZMcZAhY55PpjKj902nUbMttttmnPHD53bjfkMn6Kr0Wvzds3ZkHXZGOnlr66ntDY+NH9Wr8/4LNtm06B+G3O2yRHq+nfvD/icH1K39JrfTFQP/JthOM4mjcz7YVJoq9mYv8AWT+JbJt+evrqYXbExrHqtV5P31L8j1FYZGB7bzQbpGRmdo9DxXGfUmn4WB0l6oACccJg76ZVCooX9or/ANmRv+PVa/rf0Lorde6Zps7ta+pcM8IInOz5nAUcum06Q7zLXbGs7JKh+T/xb/VV0i969mUQ5rXzJVWxMWvi035v20Njeb5drw7NxrpZm5yI84YPBo4LXIinRjGK0itDaQhGC3YrRBERZGYREQBERAEREB57fJ7Whhk55YM+I4L0LUaan36d9OTxYd4eB/v9Vt1jB6xTD4MIiLIBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAF11Mgip5JT+hpK7FrNRT+zoxED70px5Dn9ljJ6LULizR2+pNLVsmHIHDh2jqpaxzXsD2nLXDIPaFCluLDcBGRSzH3SfcPYexR6Z6PRmcl1N+iIpRgEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAERYQAkAEk4AUUutV+LrHSAncHus8Fsb9cBh1JCTnlIR9Fo1GunrwRnFdQiIvAzNzarvuAQ1biW/pk548VvWkOAc0gg8iDzUJXpo66opD8J/u9WniCvaF2nBmDj3EuRaqlvVPIAJmuid28wthDUQTD4U0b/BykKafIwaaO1ERZAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIuuWaGIZllYz+Zy8FVeqWPIiDpnd3AfNYuSXMJNmyJABJIAHatLdbuMGGjdx6yD7f1WurbhU1fCR+GfsbwH915F4Tu14IzUe8E5OSiIvAzP/Z" style="width:44px;height:44px;border-radius:12px;flex-shrink:0;">
      <span class="text-xl font-bold tracking-tight">LinkUp</span>
    </div>
    <h1 class="text-3xl font-bold leading-tight mb-4">Join thousands of<br>users chatting now.</h1>
    <p class="text-indigo-100 text-sm leading-relaxed">Create your free account and start chatting in seconds. No credit card required.</p>
  </div>
  <!-- Steps -->
  <div class="space-y-5">
    <?php
    $steps = [
      ['1','Create your account','Just a username and password'],
      ['2','Find your friends','Search users from the sidebar'],
      ['3','Start chatting','Send messages, files and reactions'],
    ];
    foreach($steps as $i => $s): ?>
    <div class="flex items-start gap-4">
      <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0 text-sm font-bold"><?php echo $s[0]; ?></div>
      <div>
        <div class="font-semibold text-sm"><?php echo $s[1]; ?></div>
        <div class="text-indigo-200 text-xs mt-0.5"><?php echo $s[2]; ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- RIGHT PANEL -->
<div class="card w-full max-w-[400px] p-8 animate-fade-up" style="animation-delay:0.1s">

  <div class="mb-7">
    <h2 class="text-2xl font-bold text-slate-800 mb-1">Create account</h2>
    <p class="text-sm text-slate-500">Fill in the details below to get started</p>
  </div>

  <?php if(isset($error)): ?>
  <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-5 text-sm animate-fade-in">
    <span class="material-icons-round text-red-500" style="font-size:18px">error_outline</span>
    <?php echo htmlspecialchars($error); ?>
  </div>
  <?php endif; ?>

  <?php if(isset($success)): ?>
  <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 mb-5 text-sm animate-fade-in">
    <span class="material-icons-round text-green-500" style="font-size:18px">check_circle_outline</span>
    <?php echo htmlspecialchars($success); ?>
    <a href="login.php" class="ml-auto font-semibold underline">Sign In →</a>
  </div>
  <?php endif; ?>

  <form method="POST" autocomplete="off" class="space-y-4">

    <!-- Username -->
    <div>
      <label class="block text-xs text-slate-600 mb-1.5 ml-0.5" style="font-weight:600">Username</label>
      <div class="relative">
        <span class="material-icons-round absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" style="font-size:18px">person_outline</span>
        <input type="text" name="username" id="uField" class="input-field" placeholder="Choose a username" required minlength="3">
      </div>
      <p id="uHint" class="text-xs text-slate-400 mt-1 ml-0.5 hidden">Min. 3 characters</p>
    </div>

    <!-- Password -->
    <div>
      <label class="block text-xs text-slate-600 mb-1.5 ml-0.5" style="font-weight:600">Password</label>
      <div class="relative">
        <span class="material-icons-round absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" style="font-size:18px">lock_outline</span>
        <input type="password" name="password" id="pwField" class="input-field" placeholder="Create a password" required minlength="6" oninput="checkStrength(this.value)">
        <button type="button" onclick="togglePw('pwField','pwIcon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
          <span class="material-icons-round" id="pwIcon" style="font-size:18px">visibility_off</span>
        </button>
      </div>
      <!-- Strength bars -->
      <div class="flex gap-1.5 mt-2" id="strengthBars">
        <div class="strength-bar" id="sb1"></div>
        <div class="strength-bar" id="sb2"></div>
        <div class="strength-bar" id="sb3"></div>
        <div class="strength-bar" id="sb4"></div>
      </div>
      <p id="strengthLabel" class="text-xs mt-1 ml-0.5 text-slate-400">Enter a password</p>
      <!-- Requirements -->
      <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2">
        <div class="req-item" id="req-len"><span class="material-icons-round">radio_button_unchecked</span>6+ chars</div>
        <div class="req-item" id="req-upper"><span class="material-icons-round">radio_button_unchecked</span>Uppercase</div>
        <div class="req-item" id="req-num"><span class="material-icons-round">radio_button_unchecked</span>Number</div>
        <div class="req-item" id="req-sym"><span class="material-icons-round">radio_button_unchecked</span>Symbol</div>
      </div>
    </div>

    <!-- Confirm Password -->
    <div>
      <label class="block text-xs text-slate-600 mb-1.5 ml-0.5" style="font-weight:600">Confirm Password</label>
      <div class="relative">
        <span class="material-icons-round absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" style="font-size:18px">lock_outline</span>
        <input type="password" name="confirm" id="cfField" class="input-field" placeholder="Repeat your password" required oninput="checkMatch()">
        <button type="button" onclick="togglePw('cfField','cfIcon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
          <span class="material-icons-round" id="cfIcon" style="font-size:18px">visibility_off</span>
        </button>
      </div>
      <p id="matchHint" class="text-xs mt-1 ml-0.5 hidden"></p>
    </div>

    <div class="pt-1">
      <button type="submit" name="register" class="btn-primary">
        <span class="material-icons-round" style="font-size:18px">person_add</span>
        Create Account
      </button>
    </div>

  </form>

  <div class="divider">
    <span class="text-xs text-slate-400 font-medium">Already have an account?</span>
  </div>

  <a href="login.php" class="block w-full text-center py-3 border-2 border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:border-blue-400 hover:text-blue-600 transition-all">
    Sign In Instead
  </a>

</div>

<script>
const colors = ['#ef4444','#f59e0b','#3b82f6','#22c55e'];
const labels = ['Weak','Fair','Good','Strong'];

function checkStrength(v){
  let s = 0;
  const r1 = document.getElementById('req-len');
  const r2 = document.getElementById('req-upper');
  const r3 = document.getElementById('req-num');
  const r4 = document.getElementById('req-sym');

  const l = v.length >= 6;
  const u = /[A-Z]/.test(v);
  const n = /[0-9]/.test(v);
  const sym = /[^A-Za-z0-9]/.test(v);

  [r1,r2,r3,r4].forEach((el,i) => {
    const met = [l,u,n,sym][i];
    el.classList.toggle('met', met);
    el.querySelector('.material-icons-round').textContent = met ? 'check_circle' : 'radio_button_unchecked';
  });

  if(l) s++; if(l && v.length>=10) s++; if(u && n) s++; if(sym) s++;
  s = Math.min(s, 4);

  for(let i=0;i<4;i++){
    document.getElementById('sb'+(i+1)).style.background = i < s ? colors[s-1] : '#e2e8f0';
  }
  const lbl = document.getElementById('strengthLabel');
  lbl.textContent = v.length === 0 ? 'Enter a password' : (labels[s-1] || 'Weak');
  lbl.style.color = v.length === 0 ? '#94a3b8' : colors[s-1];
}

function checkMatch(){
  const pw = document.getElementById('pwField').value;
  const cf = document.getElementById('cfField').value;
  const hint = document.getElementById('matchHint');
  const field = document.getElementById('cfField');
  if(!cf) { hint.classList.add('hidden'); return; }
  if(pw === cf){
    hint.textContent = '✓ Passwords match';
    hint.className = 'text-xs mt-1 ml-0.5 text-green-500';
    field.classList.add('success'); field.classList.remove('error');
  } else {
    hint.textContent = '✗ Passwords do not match';
    hint.className = 'text-xs mt-1 ml-0.5 text-red-500';
    field.classList.add('error'); field.classList.remove('success');
  }
  hint.classList.remove('hidden');
}

function togglePw(fieldId, iconId){
  const f = document.getElementById(fieldId);
  const i = document.getElementById(iconId);
  if(f.type==='password'){ f.type='text'; i.textContent='visibility'; }
  else { f.type='password'; i.textContent='visibility_off'; }
}

document.getElementById('uField').addEventListener('input', function(){
  const hint = document.getElementById('uHint');
  if(this.value.length > 0 && this.value.length < 3){
    hint.classList.remove('hidden');
  } else { hint.classList.add('hidden'); }
});
</script>







</body>
</html>