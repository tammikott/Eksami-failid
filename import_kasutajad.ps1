Import-Module ActiveDirectory	

$CsvPath = "C:\Scripts\kasutajad.csv"
$BaseOU = "OU=Kasutajad,DC=otammik,DC=local"
$DefaultPassword = ConvertTo-SecureString "Passw0rd123!" -AsPlainText -Force

function Convert-ToUsername {
   param([string]$Name)

   $n = $Name.ToLower()
   $n = $n -replace "ä","a"
   $n = $n -replace "ö","o"
   $n = $n -replace "ü","u"
   $n = $n -replace "õ","o"
   $n = $n -replace "š","s"
   $n = $n -replace "ž","z"
   $n = $n -replace "-"," "
   $parts = $n -split "\s+"

   if ($parts.Count -ge 2) {
       return "$($parts[0]).$($parts[-1])"
   } else {
       return $parts[0]
   }
}

$Users = Import-Csv -Path $CsvPath

foreach ($User in $Users) {
   $FullName = $User.Nimi
   $Department = $User.Osakond
   $OuPath = "OU=$Department,$BaseOU"

   $ExistingOU = Get-ADOrganizationalUnit -LDAPFilter "(ou=$Department)" -SearchBase $BaseOU -ErrorAction SilentlyContinue

   if (-not $ExistingOU) {
       New-ADOrganizationalUnit -Name $Department -Path $BaseOU
       Write-Host "Loodi OU: $Department"
   }

   $BaseSam = Convert-ToUsername $FullName
   $Sam = $BaseSam
   $Counter = 2

   while (Get-ADUser -Filter "SamAccountName -eq '$Sam'" -ErrorAction SilentlyContinue) {
       $Sam = "$BaseSam$Counter"
       $Counter++
   }

   $NameParts = $FullName -split "\s+"
   $GivenName = $NameParts[0]
   $Surname = $NameParts[-1]
   $UPN = "$Sam@otammik.local"

   New-ADUser `
       -Name $FullName `
       -GivenName $GivenName `
       -Surname $Surname `
       -SamAccountName $Sam `
       -UserPrincipalName $UPN `
       -DisplayName $FullName `
       -Department $Department `
       -Path $OuPath `
       -AccountPassword $DefaultPassword `
       -Enabled $true `
       -ChangePasswordAtLogon $false

   Write-Host "Loodi kasutaja: $FullName ($Sam) OU-s $Department"
}
