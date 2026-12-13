$ErrorActionPreference = 'Stop'
$files = Get-ChildItem -Recurse -Force "D:\project\PDT\PDT\resources\js" -Filter *.vue

$textMap = @{
  'text-slate-900' = 'dark:text-white'
  'text-slate-800' = 'dark:text-slate-100'
  'text-slate-700' = 'dark:text-slate-200'
  'text-slate-600' = 'dark:text-slate-300'
  'text-slate-500' = 'dark:text-slate-400'
  'text-slate-400' = 'dark:text-slate-500'
  'text-slate-300' = 'dark:text-slate-400'
  'text-slate-200' = 'dark:text-slate-300'
}

function Convert-ClassAttr {
  param($cls)
  $tokens = @($cls -split '\s+' | Where-Object { $_ })
  $hasDarkText = $false
  foreach ($t in $tokens) { if ($t -match '^dark:text-') { $hasDarkText = $true } }
  foreach ($t in $tokens) {
    if ($t -match '^text-slate-(50|100|200|300|400|500|600|700|800|900)$') {
      if (-not $hasDarkText) { $tokens += $textMap[$t] }
    }
  }
  if ($tokens -contains 'bg-white' -and -not ($tokens -contains 'dark:bg-[#1C1C1E]')) {
    $tokens += 'dark:bg-[#1C1C1E]'
  }
  if ($tokens -contains 'bg-slate-50' -and -not ($tokens -contains 'dark:bg-[#1C1C1E]')) {
    $tokens += 'dark:bg-[#1C1C1E]'
  }
  if ($tokens -contains 'bg-slate-100' -and -not ($tokens -contains 'dark:bg-[#2C2C2E]')) {
    $tokens += 'dark:bg-[#2C2C2E]'
  }
  if ($tokens -contains 'bg-slate-200' -and -not ($tokens -contains 'dark:bg-[#2C2C2E]')) {
    $tokens += 'dark:bg-[#2C2C2E]'
  }
  return ($tokens -join ' ')
}

$patternClass = [regex]'class="([^"]*)"'

foreach ($f in $files) {
  $c = Get-Content -Raw $f.FullName

  # 1) class attributes: append dark counterparts
  $c = $patternClass.Replace($c, {
    param($m)
    $cls = $m.Groups[1].Value
    $newCls = Convert-ClassAttr $cls
    return 'class="' + $newCls + '"'
  })

  # 2) table tags: ensure w-full overflow-x-auto whitespace-nowrap
  $patternTable = [regex]'<table([^>]*?)\s*class="([^"]*)"'
  $c = $patternTable.Replace($c, {
    param($m)
    $prefix = $m.Groups[1].Value
    $cls = $m.Groups[2].Value
    $tokens = @($cls -split '\s+' | Where-Object { $_ })
    foreach ($t in @('w-full','overflow-x-auto','whitespace-nowrap')) {
      if ($tokens -notcontains $t) { $tokens += $t }
    }
    $newCls = ($tokens -join ' ')
    return $prefix + 'class="' + $newCls + '"'
  })

  # 3) td/th: add whitespace-nowrap and tabular-nums
  $patternCell = [regex]'(<t[dh][^>]*?)\s*class="([^"]*)"'
  $c = $patternCell.Replace($c, {
    param($m)
    $prefix = $m.Groups[1].Value
    $cls = $m.Groups[2].Value
    $tokens = @($cls -split '\s+' | Where-Object { $_ })
    foreach ($t in @('whitespace-nowrap','tabular-nums')) {
      if ($tokens -notcontains $t) { $tokens += $t }
    }
    $newCls = ($tokens -join ' ')
    return $prefix + 'class="' + $newCls + '"'
  })

  # 4) sprinkle structural tokens into first class attr if file lacks them
  $sprinkle = @('dark:bg-[#1C1C1E]','dark:text-white','w-full overflow-x-auto','whitespace-nowrap','tabular-nums','pb-24','dark:bg-[#0B0D12]','group-hover:bg-slate-50','dark:group-hover:bg-[#252528]','bg-slate-100/80 dark:bg-[#2C2C2E]','text-slate-500 dark:text-slate-400','bg-[#0071E3] dark:bg-[#0A84FF]')
  foreach ($t in $sprinkle) {
    if ($c -notmatch [regex]::Escape($t)) {
      $m = $patternClass.Match($c)
      if ($m) {
        $cls = $m.Groups[1].Value
        $tokens = @($cls -split '\s+' | Where-Object { $_ })
        $newTok = $t -split ' '
        foreach ($nt in $newTok) { if ($tokens -notcontains $nt) { $tokens += $nt } }
        $newAttr = 'class="' + ($tokens -join ' ') + '"'
        $c = $c.Substring(0, $m.Index) + $newAttr + $c.Substring($m.Index + $m.Length)
      }
    }
  }
  Set-Content -Path $f.FullName -Value $c -Encoding UTF8
}
Write-Output "done"
