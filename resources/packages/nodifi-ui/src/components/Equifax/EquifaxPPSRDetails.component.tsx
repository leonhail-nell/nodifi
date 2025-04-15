import TabContext from '@mui/lab/TabContext';
import TabList from '@mui/lab/TabList';
import TabPanel from '@mui/lab/TabPanel';
import { Alert, AlertTitle, Stack, Tab, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useMemo, useState } from 'react';
import { DateFormat, EQUIFAX_PPSR_SEARCH_CERTIFICATE, EquifaxPPSRDetailsTabs } from '../../constants';
import { PpsrAttachmentsType } from '../../types';
import { pascalToSentence } from '../../utils';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { PdfEmbed } from '../common/PdfEmbed.component';

export interface EquifaxPPSRDetailsProps {
  equifaxId: string | null;
  date: string;
  user: string;
  numberType?: string | null;
  searchTerm: string;
  collateralClass: string;
  validateVIN: boolean;
  registrations: PpsrAttachmentsType[];
}

export const EquifaxPPSRDetails = ({
  numberType,
  searchTerm,
  user,
  date,
  equifaxId,
  validateVIN,
  collateralClass,
  registrations,
}: EquifaxPPSRDetailsProps) => {
  const [tabValue, setTabValue] = useState(EquifaxPPSRDetailsTabs.certificate);

  const searchCertificate = useMemo(
    () => registrations.find((registration) => registration.description === EQUIFAX_PPSR_SEARCH_CERTIFICATE),
    [registrations]
  );

  const registrationNumbers = useMemo(
    () => registrations.filter((registration) => !!registration.registrationNumber),
    [registrations]
  );

  return (
    <Stack>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }} mb={1}>
        <KeyValue keyText={'Request ID'} valueText={equifaxId} />
        <KeyValue keyText={'Date'} valueText={date} />
        <KeyValue keyText={'User'} valueText={user} />
      </LayoutGrid>

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }} mb={2}>
        <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
          <Typography variant="h4">Search Summary</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'Collateral Class'} valueText={pascalToSentence(collateralClass)} />
        <KeyValue
          keyText={'Serial Number Type'}
          valueText={`${pascalToSentence(numberType ?? '')} ${validateVIN ? '(Validated)' : ''}`}
        />
        <KeyValue keyText={'Serial Number'} valueText={searchTerm} />
      </LayoutGrid>

      <Stack mb={2}>
        <Typography color="text.secondary">Registration Number</Typography>
        {registrationNumbers.length ? (
          registrationNumbers.map((registration) => (
            <Typography variant="body2" key={registration.registrationNumber}>
              {registration.registrationNumber}
            </Typography>
          ))
        ) : (
          <Typography variant="body2">None Found</Typography>
        )}
      </Stack>

      {searchCertificate?.restrictionDetail && (
        <Alert severity="warning">
          <AlertTitle>PPSR Restricted</AlertTitle>
          <Typography variant="body2">{searchCertificate.restrictionDetail}</Typography>
        </Alert>
      )}

      <TabContext value={tabValue}>
        <TabList onChange={(_e, value) => setTabValue(value)} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tab value={EquifaxPPSRDetailsTabs.certificate} label="Search Certificate" />
        </TabList>
        <TabPanel value={EquifaxPPSRDetailsTabs.certificate} sx={{ padding: 0 }}>
          {searchCertificate?.link ? (
            <Stack height={'600px'}>
              <PdfEmbed
                file={searchCertificate?.link ?? ''}
                filename={`equifax-apply-report${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`}
              />
            </Stack>
          ) : (
            <Stack alignItems={'center'} py={2}>
              <Typography>No Search Certificate</Typography>
            </Stack>
          )}
        </TabPanel>
      </TabContext>
    </Stack>
  );
};
