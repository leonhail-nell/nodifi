import { LayoutGrid } from '@/components';
import { BusinessContactsProps } from '@/pages';
import { ArrowForwardIosSharp, EmailOutlined, LocalPhoneOutlined } from '@mui/icons-material';
import {
  AccordionProps,
  AccordionSummaryProps,
  Accordion as MuiAccordion,
  AccordionDetails as MuiAccordionDetails,
  AccordionSummary as MuiAccordionSummary,
  Stack,
  Typography,
  styled,
} from '@mui/material';
import { SyntheticEvent, useState } from 'react';

const Accordion = styled((props: AccordionProps) => <MuiAccordion disableGutters elevation={0} {...props} />)(() => ({
  flexDirection: 'row-reverse',
  border: 'none',
}));

const AccordionSummary = styled((props: AccordionSummaryProps) => (
  <MuiAccordionSummary expandIcon={<ArrowForwardIosSharp sx={{ fontSize: '0.9rem' }} />} {...props} />
))(({ theme }) => ({
  backgroundColor: theme.palette.mode === 'dark' ? 'rgba(255, 255, 255, .05)' : 'rgba(0, 0, 0, .03)',
  flexDirection: 'row-reverse',
  '& .MuiAccordionSummary-expandIconWrapper.Mui-expanded': {
    transform: 'rotate(90deg)',
  },
  border: `1px solid ${theme.palette.divider}`,
  '& .MuiAccordionSummary-content': {
    marginLeft: theme.spacing(1),
  },
}));

const AccordionDetails = styled(MuiAccordionDetails)(({ theme }) => ({
  paddingTop: theme.spacing(3),
  paddingLeft: theme.spacing(0),
  paddingRight: theme.spacing(0),
}));

export const BusinessContacts = (props: BusinessContactsProps) => {
  const { abn, acn } = props;

  const [expanded, setExpanded] = useState<string | false>('panel1');

  const handleAccordionChange = (panel: string) => (_event: SyntheticEvent, newExpanded: boolean) => {
    setExpanded(newExpanded ? panel : false);
  };

  return (
    <Stack spacing={4} sx={{ py: 4 }}>
      {abn || acn ? (
        <Stack direction="row" spacing={4}>
          {abn && (
            <Stack>
              <Typography>ABN</Typography>
              {props.abn ? <Typography>{props.abn}</Typography> : <>&mdash;</>}
            </Stack>
          )}
          {acn && (
            <Stack>
              <Typography>ACN</Typography>
              {props.acn ? <Typography>{props.acn}</Typography> : <>&mdash;</>}
            </Stack>
          )}
        </Stack>
      ) : null}

      <Accordion expanded={expanded === 'panel1'} onChange={handleAccordionChange('panel1')}>
        <AccordionSummary>
          <Typography>Details</Typography>
        </AccordionSummary>

        <AccordionDetails>
          <LayoutGrid spacing={4} breakPoints={{ xs: 12, sm: 6 }}>
            <Stack spacing={2}>
              <Typography variant="h5">Broker Support</Typography>

              {props.brokerSupport &&
                props.brokerSupport.map((item) => {
                  return (
                    <Stack key={item.name} spacing={1} paddingBottom={2}>
                      <Typography variant="body2">{item.name}</Typography>

                      {item.phone && (
                        <Stack direction="row" spacing={1}>
                          <LocalPhoneOutlined fontSize="small" />
                          <Typography>{item.phone}</Typography>
                        </Stack>
                      )}

                      {item.email && (
                        <Stack direction="row" spacing={1}>
                          <EmailOutlined fontSize="small" />
                          <Typography>{item.email}</Typography>
                        </Stack>
                      )}
                    </Stack>
                  );
                })}
            </Stack>

            <Stack direction="column" spacing={2}>
              <Typography variant="h5">Customer Support</Typography>

              {props.customerSupport &&
                props.customerSupport.map((item) => {
                  return (
                    <Stack key={item.name} spacing={1} paddingBottom={2}>
                      <Typography variant="body2">{item.name}</Typography>

                      {item.phone && (
                        <Stack direction="row" spacing={1}>
                          <LocalPhoneOutlined fontSize="small" />
                          <Typography>{item.phone}</Typography>
                        </Stack>
                      )}

                      {item.email && (
                        <Stack direction="row" spacing={1}>
                          <EmailOutlined fontSize="small" />
                          <Typography>{item.email}</Typography>
                        </Stack>
                      )}
                    </Stack>
                  );
                })}
            </Stack>
          </LayoutGrid>
        </AccordionDetails>
      </Accordion>
    </Stack>
  );
};
