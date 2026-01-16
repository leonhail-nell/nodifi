import Checklist from '@mui/icons-material/Checklist';
import FormatBold from '@mui/icons-material/FormatBold';
import FormatItalic from '@mui/icons-material/FormatItalic';
import FormatListBulleted from '@mui/icons-material/FormatListBulleted';
import FormatListNumbered from '@mui/icons-material/FormatListNumbered';
import FormatUnderlined from '@mui/icons-material/FormatUnderlined';
import { Paper, Stack, ToggleButton, ToggleButtonGroup, Tooltip } from '@mui/material';
import { useMemo } from 'react';
import { TextEditorActionButtonOptions } from '../../../types';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';

export const TextEditorScratchPadButtons = () => {
  const { editor } = useTextEditorFieldContext();

  const textFormattingOptions: TextEditorActionButtonOptions[] = useMemo(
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

  const listOptions: TextEditorActionButtonOptions[] = useMemo(
    () => [
      {
        name: 'Numbered List',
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
    ],
    [editor]
  );

  const taskListOptions: TextEditorActionButtonOptions[] = useMemo(
    () => [
      {
        name: 'Checklist',
        icon: () => Checklist,
        isActive: () => editor?.isActive('taskList'),
        disabled: !editor?.can().chain().focus().toggleTaskList().run() || !editor?.isEditable,
        command: () => editor?.chain().focus().toggleTaskList().run(),
      },
    ],
    [editor]
  );

  const renderToggleButton = (option: TextEditorActionButtonOptions) => {
    const Icon = option.icon();
    return (
      <Tooltip title={option.name} placement={'top'} arrow key={option.name}>
        <ToggleButton
          value={option.name}
          onClick={option.command}
          disabled={option.disabled}
          selected={option.isActive()}
          sx={{
            paddingX: '6px',
          }}
        >
          {Icon && <Icon />}
        </ToggleButton>
      </Tooltip>
    );
  };

  return (
    <Paper
      elevation={0}
      sx={(theme) => ({
        position: 'sticky',
        top: 0,
        zIndex: 3,
        paddingTop: theme.spacing(1),
        paddingBottom: theme.spacing(0.5),
      })}
    >
      <Stack spacing={1.25} direction={'row'}>
        <ToggleButtonGroup size={'small'}>{textFormattingOptions.map(renderToggleButton)}</ToggleButtonGroup>
        <ToggleButtonGroup size={'small'}>{listOptions.map(renderToggleButton)}</ToggleButtonGroup>
        <ToggleButtonGroup size={'small'}>{taskListOptions.map(renderToggleButton)}</ToggleButtonGroup>
      </Stack>
    </Paper>
  );
};
