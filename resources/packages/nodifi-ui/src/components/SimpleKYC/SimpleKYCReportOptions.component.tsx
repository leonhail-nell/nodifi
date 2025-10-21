import { Box, Card, CardProps, Stack, Typography, styled } from '@mui/material';
import { ReportOptions, TypeOfReportOptions } from '../../constants';

interface SimpleKYCReportOptionsProps {
  value: TypeOfReportOptions;
  onClick: (option: TypeOfReportOptions) => void;
}

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  borderColor: 'lightgray',
  borderStyle: 'solid',
  cursor: 'pointer',
  '&:hover, &.active': {
    borderColor: theme.palette.primary.main,
  },
}));

export const SimpleKYCReportOptions = ({ value, onClick }: SimpleKYCReportOptionsProps) => {
  return (
    <Stack spacing={2}>
      <StyledCard
        variant="outlined"
        className={value === ReportOptions.RunFill ? 'active' : ''}
        onClick={() => onClick(ReportOptions.RunFill)}
      >
        <Stack direction="row" spacing={2} padding={2} alignItems="center" justifyContent="space-between">
          <Stack>
            {value === ReportOptions.RunFill ? (
              <Box
                component={'span'}
                display={'block'}
                height={'12px'}
                width={'12px'}
                borderRadius={'8px'}
                bgcolor={(theme) => theme.palette.primary.main}
                sx={(theme) => ({
                  outline: '4px solid',
                  outlineColor: theme.palette.grey[300],
                })}
              />
            ) : (
              <Box
                component={'span'}
                display={'block'}
                height={'12px'}
                width={'12px'}
                borderRadius={'8px'}
                bgcolor={(theme) => theme.palette.background.paper}
                sx={(theme) => ({
                  outline: '4px solid',
                  outlineColor: theme.palette.grey[300],
                })}
              />
            )}
          </Stack>
          <Stack>
            <Typography variant="body1" fontWeight={700}>
              Run and Fill
            </Typography>
            <Typography variant="small">
              Use this option to run the SimpleKYC report and pull it straight into an application. This is common for
              simple company structures.
            </Typography>
          </Stack>
        </Stack>
      </StyledCard>
      <StyledCard
        variant="outlined"
        className={value === ReportOptions.RunReview ? 'active' : ''}
        onClick={() => onClick(ReportOptions.RunReview)}
      >
        <Stack direction="row" spacing={2} padding={2} alignItems="center" justifyContent="space-between">
          <Stack>
            {value === ReportOptions.RunReview ? (
              <Box
                component={'span'}
                display={'block'}
                height={'12px'}
                width={'12px'}
                borderRadius={'8px'}
                bgcolor={(theme) => theme.palette.primary.main}
                sx={(theme) => ({
                  outline: '4px solid',
                  outlineColor: theme.palette.grey[300],
                })}
              />
            ) : (
              <Box
                component={'span'}
                display={'block'}
                height={'12px'}
                width={'12px'}
                borderRadius={'8px'}
                bgcolor={(theme) => theme.palette.background.paper}
                sx={(theme) => ({
                  outline: '4px solid',
                  outlineColor: theme.palette.grey[300],
                })}
              />
            )}
          </Stack>
          <Stack>
            <Typography variant="body1" fontWeight={700}>
              Run and Review
            </Typography>
            <Typography variant="small">
              Use this option to run the SimpleKYC report and fo to the Role Tree to review the business structure and
              interact with the role tree.
            </Typography>
          </Stack>
        </Stack>
      </StyledCard>
    </Stack>
  );
};
