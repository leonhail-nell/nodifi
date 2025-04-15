import FormatClear from '@mui/icons-material/FormatClear';
import { ToggleButton, ToggleButtonGroup, Tooltip } from '@mui/material';
import { useMemo } from 'react';
import { TextEditorActionButtonOptions } from '../../../types';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';

export const TextEditorUnstyleButtons = () => {
  const { editor } = useTextEditorFieldContext();

  const UnstyleOptions: TextEditorActionButtonOptions[] = useMemo(
    () => [
      {
        name: 'Unmark',
        icon: () => FormatClear,
        command: () => editor?.chain().focus().unsetAllMarks().run(),
        isActive: () => false,
        disabled: !editor?.isEditable,
      },
    ],
    [editor]
  );
  return (
    <ToggleButtonGroup size="small">
      {UnstyleOptions.map((option) => {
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
