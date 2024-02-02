import { LinkMenuState, TextEditorLinkMenu } from '@/components';
import { TextEditorActionButtonOptions } from '@/types';
import { Link } from '@mui/icons-material';
import { ToggleButton, ToggleButtonGroup, Tooltip } from '@mui/material';
import { useCurrentEditor } from '@tiptap/react';
import { MouseEvent, useCallback, useEffect, useMemo, useState } from 'react';

export const TextEditorLinkButtons = () => {
  const { editor } = useCurrentEditor();
  const [linkAnchorEl, setLinkAnchorEl] = useState<null | HTMLElement>(null);

  const storage = useMemo(() => editor?.storage.linkMenuHandler, [editor?.storage.linkMenuHandler]);
  const menuState = useMemo(() => storage?.state, [storage.state]);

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
      {editor && (
        <TextEditorLinkMenu open={menuState !== LinkMenuState.hidden} editor={editor} anchorEl={linkAnchorEl} />
      )}
    </>
  );
};
