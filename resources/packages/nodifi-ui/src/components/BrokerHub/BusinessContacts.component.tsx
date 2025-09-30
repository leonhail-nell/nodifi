import EmailOutlined from '@mui/icons-material/EmailOutlined';
import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import { Accordion, AccordionDetails, AccordionSummary, Stack, Typography } from '@mui/material';
import { SyntheticEvent, useState } from 'react';
import { BusinessContactsProps } from '../../types/brokerhub';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const BusinessContacts = ({ abn, acn, brokerSupport, customerSupport }: BusinessContactsProps) => {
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
              {abn ? <Typography>{abn}</Typography> : <>&mdash;</>}
            </Stack>
          )}
          {acn && (
            <Stack>
              <Typography>ACN</Typography>
              {acn ? <Typography>{acn}</Typography> : <>&mdash;</>}
            </Stack>
          )}
        </Stack>
      ) : null}

      <Accordion expanded={expanded === 'panel1'} onChange={handleAccordionChange('panel1')}>
        <AccordionSummary expandIcon={<ExpandMoreIcon />}>
          <Typography variant="body2">Details</Typography>
        </AccordionSummary>

        <AccordionDetails>
          <LayoutGrid spacing={4} breakPoints={{ xs: 12, sm: 6 }}>
            <Stack spacing={2}>
              <Typography variant="h5">Broker Support</Typography>

              {brokerSupport &&
                brokerSupport.map((item) => {
                  return (
                    <Stack key={item.name} spacing={1} paddingBottom={3}>
                      <Typography variant="body2">{item.name}</Typography>

                      {item.phone && (
                        <Stack direction="row" spacing={2}>
                          <LocalPhoneOutlined fontSize="small" />
                          <Typography>{item.phone}</Typography>
                        </Stack>
                      )}

                      {item.email && (
                        <Stack direction="row" spacing={2}>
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

              {customerSupport &&
                customerSupport.map((item) => {
                  return (
                    <Stack key={item.name} spacing={1} paddingBottom={3}>
                      <Typography variant="body2">{item.name}</Typography>

                      {item.phone && (
                        <Stack direction="row" spacing={2}>
                          <LocalPhoneOutlined fontSize="small" />
                          <Typography>{item.phone}</Typography>
                        </Stack>
                      )}

                      {item.email && (
                        <Stack direction="row" spacing={2}>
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
