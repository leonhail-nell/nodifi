import FormatListBulleted from '@mui/icons-material/FormatListBulleted';
import FormatListNumbered from '@mui/icons-material/FormatListNumbered';
import { Menu, MenuItem, ToggleButton, ToggleButtonGroup, Tooltip } from '@mui/material';
import { MouseEvent, useCallback, useMemo, useState } from 'react';
import { TextEditorAlignmentOptions } from '../../../constants';
import { TextEditorActionButtonOptions } from '../../../types';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';

export const TextEditorFormattingButtons = () => {
  const [textAlignAnchorEl, setTextALignAnchorEl] = useState<null | HTMLElement>(null);

  const { editor } = useTextEditorFieldContext();

  const openTextAlignMenu = useMemo(() => Boolean(textAlignAnchorEl), [textAlignAnchorEl]);

  const handleClickTextAlign = useCallback(
    (event?: MouseEvent<HTMLElement>) => {
      if (event) {
        setTextALignAnchorEl(event.currentTarget);
      }
    },
    [setTextALignAnchorEl]
  );

  const handleSelect = useCallback(
    (value: string) => {
      const selected = TextEditorAlignmentOptions.find((opt) => opt.value === value);

      if (selected) {
        editor?.chain().setTextAlign(selected.value).focus().run();
        setTextALignAnchorEl(null);
      }
    },
    [editor]
  );

  const FormattingOptions: TextEditorActionButtonOptions[] = useMemo(
    () => [
      {
        name: 'Order List',
        icon: () => FormatListNumbered,
        command: () => editor?.chain().focus().toggleOrderedList().run(),
        isActive: () => editor?.isActive('orderedList'),
        disabled: !editor?.can().chain().focus().toggleOrderedList().run() || !editor?.isEditable,
      },
      {
        name: 'Bullet List',
        icon: () => FormatListBulleted,
        isActive: () => editor?.isActive('bulletList'),
        disabled: !editor?.can().chain().focus().toggleBulletList().run() || !editor?.isEditable,
        command: () => editor?.chain().focus().toggleBulletList().run(),
      },
      {
        name: 'Text Align',
        isActive: () => false,
        icon: () =>
          TextEditorAlignmentOptions.find(
            (opt) =>
              opt.value === (editor?.getAttributes('paragraph').textAlign || editor?.getAttributes('heading').textAlign)
          )?.icon,
        disabled: !editor?.isEditable,
        command: (e) => handleClickTextAlign(e),
      },
    ],
    [editor, handleClickTextAlign]
  );
  return (
    <>
      <ToggleButtonGroup size="small">
        {FormattingOptions.map((option) => {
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
      <Menu anchorEl={textAlignAnchorEl} open={openTextAlignMenu} onClose={() => setTextALignAnchorEl(null)}>
        {TextEditorAlignmentOptions.map((opt) => {
          const Icon = opt.icon;
          return (
            <MenuItem
              key={opt.value}
              selected={
                opt.value ===
                (editor?.getAttributes('paragraph').textAlign || editor?.getAttributes('heading').textAlign)
              }
              onClick={() => handleSelect(opt.value)}
            >
              <Icon />
            </MenuItem>
          );
        })}
      </Menu>
    </>
  );
};
