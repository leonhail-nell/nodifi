import Undo from '@mui/icons-material/Undo';
import {
  Box,
  ButtonBase,
  type ButtonBaseProps,
  CircularProgress,
  IconButton,
  Tooltip,
  Typography,
  useTheme,
} from '@mui/material';
import { InsightsThemeProvider } from '@nodifi/ui';

type NodifiInsightsButtonProps = Omit<ButtonBaseProps, 'children'> & {
  loading?: boolean;
  showUndo?: boolean;
  onUndo?: () => void;
  disabledTooltip?: string;
};

export const NodifiInsightsButton = ({
  loading,
  disabled,
  showUndo,
  onUndo,
  disabledTooltip = '2 Consecutive Years Required',
  sx,
  ...props
}: NodifiInsightsButtonProps) => {
  const isDisabled = loading || disabled;
  const theme = useTheme();

  return (
    <InsightsThemeProvider>
      <Tooltip title={disabled ? disabledTooltip : ''} placement={'top'}>
        <Box sx={{ position: 'relative', display: 'inline-flex' }}>
          {showUndo && (
            <IconButton
              onClick={onUndo}
              size={'small'}
              sx={(theme) => ({
                position: 'absolute',
                right: `calc(100% - 10px)`,
                top: '50%',
                transform: 'translateY(-50%)',
                zIndex: 0,
                borderRadius: 2,
                backgroundColor: theme.palette.primary.main,
                color: theme.palette.common.white,
                pl: 1.75,
                pr: 2.25,
                py: 1.25,
                minHeight: 32,
                minWidth: 'auto',
                '&:hover': {
                  backgroundColor: theme.palette.primary.dark,
                },
              })}
            >
              <Undo sx={{ fontSize: 18 }} />
            </IconButton>
          )}

          <ButtonBase
            {...props}
            disabled={isDisabled}
            sx={{
              position: 'relative',
              zIndex: 1,
              borderRadius: 2,
              border: `2px solid ${disabled ? theme.palette.grey[50] : '#FFF'}`,
              backgroundColor: disabled ? theme.palette.grey[100] : theme.palette.grey[50],
              boxShadow: disabled ? 'none' : '0 6px 16px -8px rgba(69, 63, 199, 0.80)',
              display: 'inline-flex',
              alignItems: 'center',
              justifyContent: 'center',
              gap: 1,
              px: 1.75,
              py: 1.25,
              minHeight: 34,
              minWidth: 'auto',
              '&:hover': {
                backgroundColor: theme.palette.grey[100],
                boxShadow: '0 6px 16px -8px rgba(69, 63, 199, 0.80)',
              },
              ...sx,
            }}
          >
            {loading && <CircularProgress size={14} color={'primary'} sx={{ position: 'absolute' }} />}

            <Box
              component={'img'}
              src={'/assets/img/nodifi-ai-icon.svg'}
              sx={{
                height: 14,
                opacity: loading ? 0 : disabled ? 0.5 : 1,
              }}
            />

            <Typography
              sx={(theme) => ({
                color: disabled ? theme.palette.grey[400] : theme.palette.text.primary,
                fontSize: 14,
                fontFamily: 'Inter',
                fontWeight: 500,
                lineHeight: 1,
                opacity: loading ? 0 : 1,
              })}
            >
              Generate
            </Typography>
          </ButtonBase>
        </Box>
      </Tooltip>
    </InsightsThemeProvider>
  );
};
