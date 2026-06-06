!macro customInstall
  CopyFiles /SILENT "$INSTDIR\${UNINSTALL_FILENAME}" "$INSTDIR\uninstall.exe"
!macroend

!macro customUnInstall
  Delete "$INSTDIR\uninstall.exe"
  RMDir /r "$APPDATA\Maze Runner"
  RMDir /r "$LOCALAPPDATA\Maze Runner"
!macroend
