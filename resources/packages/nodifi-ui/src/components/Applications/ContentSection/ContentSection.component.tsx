import ExpandMore from '@mui/icons-material/ExpandMore';
import VisibilityOff from '@mui/icons-material/VisibilityOff';
import {
  Accordion,
  AccordionDetails,
  AccordionProps,
  AccordionSummary,
  Box,
  IconButton,
  Stack,
  styled,
  Typography,
} from '@mui/material';
import { ReactElement, ReactNode } from 'react';

interface ContentSectionPanelProps extends AccordionProps {
  heading: string;
  subHeading?: string;
  pageBreak?: boolean;
  enabled?: boolean;
  expanded: boolean;
  children: NonNullable<ReactNode>;
  onEnabled?: (enabled: boolean) => void;
  onExpanded: (expanded: boolean) => void;
}

const StyledAccordion = styled(Accordion)(({ theme }) => ({
  marginTop: '0 !important',
  marginBottom: 16,
  boxShadow:
    '0px 1px 5px 0px rgba(0, 0, 0, 0.10), 0px 2px 2px 0px rgba(0, 0, 0, 0.12), 0px 3px 1px -2px rgba(0, 0, 0, 0.16)',
  borderRadius: 4,
  '&.Mui-disabled': {
    backgroundColor: theme.palette.grey[100],
    pointerEvents: 'all !important',
    '& .MuiIconButton-root': {
      pointerEvents: 'all',
      opacity: 1,
    },
  },
  '&:before': {
    display: 'none',
  },
}));

export const ContentSection = ({
  heading,
  subHeading,
  enabled,
  expanded,
  onEnabled,
  onExpanded,
  pageBreak = false,
  children,
  ...rest
}: ContentSectionPanelProps): ReactElement => {
  const computedEnabled = !!onEnabled ? enabled : true;
  return (
    <StyledAccordion
      onChange={(_, isExpanded) => {
        if (computedEnabled) {
          onExpanded(isExpanded);
        }
      }}
      expanded={expanded}
      defaultExpanded
      className={!computedEnabled ? 'Mui-disabled' : ''}
      sx={{
        ...(pageBreak && {
          '&:after': {
            display: 'block',
            content: '"Page Break"',
            fontWeight: 'bold',
            fontSize: 12,
            width: '100%',
            px: 2,
            py: 1,
            backgroundColor: 'rgba(235, 231, 248, 0.5)',
          },
        }),
      }}
      {...rest}
    >
      <AccordionSummary
        expandIcon={<ExpandMore />}
        className={!computedEnabled ? 'Mui-disabled' : ''}
        sx={{
          my: 0,
          minHeight: '56px !important',
          '&>span': { my: '12px !important' },
        }}
        data-testid={'credit-paper-content-section-accordion-summary'}
      >
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} width={'100%'}>
          <Box sx={{ paddingRight: 4, flexGrow: 1, minWidth: 250, maxWidth: 250 }}>
            <Typography variant={'label'}>{heading}</Typography>
          </Box>

          <Box sx={{ px: 4, flexGrow: 1 }}>
            <Typography sx={{ color: 'grey' }}>{!computedEnabled ? 'Hidden' : subHeading}</Typography>
          </Box>

          {!!onEnabled && (
            <IconButton
              data-testid={'credit-paper-content-section-visibility'}
              component={'span'}
              disableRipple
              onClick={(e) => {
                e.stopPropagation();
                onEnabled(!computedEnabled);
                onExpanded(!computedEnabled);
              }}
              sx={{
                zIndex: 666,
                pointerEvents: 'auto',
                '&:hover': {
                  backgroundColor: 'transparent',
                },
              }}
            >
              <VisibilityOff color={computedEnabled ? 'disabled' : 'info'} />
            </IconButton>
          )}
        </Stack>
      </AccordionSummary>

      <AccordionDetails data-testid={'credit-paper-content-section-accordion-details'}>{children}</AccordionDetails>
    </StyledAccordion>
  );
};
