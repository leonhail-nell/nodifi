import FormatBold from '@mui/icons-material/FormatBold';
import FormatItalic from '@mui/icons-material/FormatItalic';
import FormatUnderlined from '@mui/icons-material/FormatUnderlined';
import { ToggleButton, ToggleButtonGroup, Tooltip } from '@mui/material';
import { useMemo } from 'react';
import { TextEditorActionButtonOptions } from '../../../types';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';

export const TextEditorStyleButtons = () => {
  const { editor } = useTextEditorFieldContext();

  const StyleOptions: TextEditorActionButtonOptions[] = useMemo(
    () => [
      {
        name: 'Bold',
        icon: () => FormatBold,
        command: () => editor?.chain().focus().toggleBold().run(),
        isActive: () => editor?.isActive('bold'),
        disabled: !editor?.can().chain().focus().toggleBold().run() || !editor?.isEditable,
      },
      {
        name: 'Italic',
        icon: () => FormatItalic,
        command: () => editor?.chain().focus().toggleItalic().run(),
        isActive: () => editor?.isActive('italic'),
        disabled: !editor?.can().chain().focus().toggleItalic().run() || !editor?.isEditable,
      },
      {
        name: 'Underline',
        icon: () => FormatUnderlined,
        command: () => editor?.chain().focus().toggleUnderline().run(),
        isActive: () => editor?.isActive('underline'),
        disabled: !editor?.can().chain().focus().toggleUnderline().run() || !editor?.isEditable,
      },
    ],
    [editor]
  );
  return (
    <ToggleButtonGroup size="small">
      {StyleOptions.map((option) => {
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
  );
};
