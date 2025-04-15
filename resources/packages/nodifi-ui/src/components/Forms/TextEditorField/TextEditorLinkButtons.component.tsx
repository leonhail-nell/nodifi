import Link from '@mui/icons-material/Link';
import { ToggleButton, ToggleButtonGroup, Tooltip } from '@mui/material';
import { MouseEvent, useCallback, useEffect, useMemo, useState } from 'react';
import { TextEditorActionButtonOptions } from '../../../types';
import { LinkMenuState } from './TextEditorCustomExtensions';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';
import { TextEditorLinkMenu } from './TextEditorLinkMenu.component';

export const TextEditorLinkButtons = () => {
  const [linkAnchorEl, setLinkAnchorEl] = useState<null | HTMLElement>(null);

  const { editor } = useTextEditorFieldContext();

  const menuState = useMemo(() => editor?.storage.linkMenuHandler.state, [editor?.storage.linkMenuHandler.state]);
  const showLinkMenu = useMemo(
    () => menuState !== LinkMenuState.hidden && linkAnchorEl !== null,
    [menuState, linkAnchorEl]
  );

  const handleClickLink = useCallback(
    (event?: MouseEvent<HTMLElement>) => {
      if (event) {
        setLinkAnchorEl(event.currentTarget);
        editor?.commands.openLinkMenu();
      }
    },
    [editor, setLinkAnchorEl]
  );

  useEffect(() => {
    if (menuState === LinkMenuState.hidden) {
      setLinkAnchorEl(null);
    }
  }, [setLinkAnchorEl, menuState]);

  const LinkOptions: TextEditorActionButtonOptions[] = useMemo(
    () => [
      {
        name: 'Link',
        icon: () => Link,
        command: (e) => handleClickLink(e),
        isActive: () => editor?.isActive('link'),
        disabled: !editor?.isEditable,
      },
    ],
    [editor, handleClickLink]
  );
  return (
    <>
      <ToggleButtonGroup size="small">
        {LinkOptions.map((option) => {
          const Icon = option.icon();
          return (
            <Tooltip title={option.name} placement="top" arrow key={option.name}>
              <ToggleButton
                value={option.name}
                onClick={option.command}
                disabled={option.disabled}
                selected={option.isActive()}
              >
                {Icon && <Icon />}
              </ToggleButton>
            </Tooltip>
          );
        })}
      </ToggleButtonGroup>
      {editor && <TextEditorLinkMenu open={showLinkMenu} editor={editor} anchorEl={linkAnchorEl} />}
    </>
  );
};
