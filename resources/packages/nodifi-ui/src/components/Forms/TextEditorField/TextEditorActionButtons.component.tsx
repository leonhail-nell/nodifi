import {
  TextEditorFormattingButtons,
  TextEditorLinkButtons,
  TextEditorSelectHeading,
  TextEditorStyleButtons,
  TextEditorUnstyleButtons,
} from '@/components';
import { Paper, Stack } from '@mui/material';

export const TextEditorActionButtons = () => {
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
      <Stack spacing={2} direction="row">
        <TextEditorSelectHeading />
        <TextEditorStyleButtons />
        <TextEditorFormattingButtons />
        <TextEditorLinkButtons />
        <TextEditorUnstyleButtons />
      </Stack>
    </Paper>
  );
};
