import { BusinessContactsProps } from '@/pages/BrokerHub/types';
import { EmailOutlined, LocalPhoneOutlined } from '@mui/icons-material';
import ArrowForwardIosSharpIcon from '@mui/icons-material/ArrowForwardIosSharp';
import { Stack, Typography, styled } from '@mui/material';
import MuiAccordion, { AccordionProps } from '@mui/material/Accordion';
import MuiAccordionDetails from '@mui/material/AccordionDetails';
import MuiAccordionSummary, { AccordionSummaryProps } from '@mui/material/AccordionSummary';
import Grid from '@mui/system/Unstable_Grid';
import { SyntheticEvent, useState } from 'react';

const Accordion = styled((props: AccordionProps) => <MuiAccordion disableGutters elevation={0} {...props} />)(() => ({
  flexDirection: 'row-reverse',
  border: 'none',
}));

const AccordionSummary = styled((props: AccordionSummaryProps) => (
  <MuiAccordionSummary expandIcon={<ArrowForwardIosSharpIcon sx={{ fontSize: '0.9rem' }} />} {...props} />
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
    <Stack direction="column" spacing={4} sx={{ py: 4 }}>
      {abn || acn ? (
        <Stack direction="row" spacing={4}>
          {abn && (
            <Stack direction="column">
              <Typography>ABN</Typography>
              {props.abn ? <Typography>{props.abn}</Typography> : <>&mdash;</>}
            </Stack>
          )}
          {acn && (
            <Stack direction="column">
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
          <Grid container spacing={4}>
            <Grid xs={12} sm={6}>
              <Stack direction="column" spacing={2}>
                <Typography variant="h5" sx={{ fontWeight: 700 }}>
                  Broker Support
                </Typography>
                {props.brokerSupport &&
                  props.brokerSupport.map((item) => {
                    return (
                      <Stack
                        key={item.name}
                        sx={{ borderBottom: 1, borderColor: 'divider' }}
                        spacing={1}
                        paddingBottom={2}
                      >
                        <Typography fontWeight={700}>{item.name}</Typography>
                        {item.phone && (
                          <Stack direction="row" spacing={1}>
                            <LocalPhoneOutlined />
                            <Typography>{item.phone}</Typography>
                          </Stack>
                        )}
                        {item.email && (
                          <Stack direction="row" spacing={1}>
                            <EmailOutlined />
                            <Typography>{item.email}</Typography>
                          </Stack>
                        )}
                      </Stack>
                    );
                  })}
              </Stack>
            </Grid>
            <Grid xs={12} sm={6}>
              <Stack direction="column" spacing={2}>
                <Typography variant="h5" sx={{ fontWeight: 700 }}>
                  Customer Support
                </Typography>
                {props.customerSupport &&
                  props.customerSupport.map((item) => {
                    return (
                      <Stack
                        key={item.name}
                        sx={{ borderBottom: 1, borderColor: 'divider' }}
                        spacing={1}
                        paddingBottom={2}
                      >
                        <Typography fontWeight={700}>{item.name}</Typography>
                        {item.phone && (
                          <Stack direction="row" spacing={1}>
                            <LocalPhoneOutlined />
                            <Typography>{item.phone}</Typography>
                          </Stack>
                        )}
                        {item.email && (
                          <Stack direction="row" spacing={1}>
                            <EmailOutlined />
                            <Typography>{item.email}</Typography>
                          </Stack>
                        )}
                      </Stack>
                    );
                  })}
              </Stack>
            </Grid>
          </Grid>
        </AccordionDetails>
      </Accordion>
    </Stack>
  );
};
