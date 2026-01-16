import { Paper, Stack } from '@mui/material';
import { useTextEditorFieldContext } from './TextEditorFieldProvider.component';
import { TextEditorFormattingButtons } from './TextEditorFormattingButtons.component';
import { TextEditorLinkButtons } from './TextEditorLinkButtons.component';
import { TextEditorScratchPadButtons } from './TextEditorScratchPadButtons.component';
import { TextEditorSelectHeading } from './TextEditorSelectHeading.component';
import { TextEditorStyleButtons } from './TextEditorStyleButtons.component';
import { TextEditorUnstyleButtons } from './TextEditorUnstyleButtons.component';

export const TextEditorActionButtons = () => {
  const { isScratchPad } = useTextEditorFieldContext();

  if (isScratchPad) {
    return <TextEditorScratchPadButtons />;
  }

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
