import ContentCopy from '@mui/icons-material/ContentCopy';
import { Box, Button, ClickAwayListener, FormLabel, Paper, Stack, TextField, Tooltip } from '@mui/material';
import { useCallback, useState } from 'react';

export const GroupSettingWidgetEditScript = ({ widgetScript }: { widgetScript: string }) => {
  const [tooltipOpen, setTooltipOpen] = useState(false);

  const handleCopy = useCallback(() => {
    if (widgetScript) {
      navigator.clipboard.writeText(widgetScript).then(() => setTooltipOpen(true));
    }
  }, [widgetScript, setTooltipOpen]);

  return (
    <Stack spacing={1}>
      <FormLabel>Embeded Code</FormLabel>
      <Paper elevation={0} sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })}>
        <TextField
          fullWidth
          value={widgetScript}
          sx={{ textarea: { fontFamily: 'monospace' } }}
          multiline
          InputProps={{
            readOnly: true,
          }}
        />
      </Paper>
      <Stack alignItems={'flex-end'} marginTop={1}>
        <Box>
          <ClickAwayListener onClickAway={() => setTooltipOpen(false)}>
            <Tooltip
              PopperProps={{
                disablePortal: true,
              }}
              onClose={() => setTooltipOpen(false)}
              open={tooltipOpen}
              arrow
              disableFocusListener
              disableHoverListener
              disableTouchListener
              title="Copied"
            >
              <Button
                variant={'light'}
                color={'primary'}
                startIcon={<ContentCopy fontSize={'small'} color={'primary'} />}
                onClick={handleCopy}
              >
                Copy To Clipboard
              </Button>
            </Tooltip>
          </ClickAwayListener>
        </Box>
      </Stack>
    </Stack>
  );
};
