import { KeyValue, LayoutGrid, LayoutGridItem, PdfEmbed } from '@/components';
import { EQUIFAX_PPSR_SEARCH_CERTIFICATE, EquifaxPPSRDetailsTabs } from '@/constants';
import { PpsrAttachmentsType } from '@/types';
import { ExpandMore } from '@mui/icons-material';
import { TabContext, TabList, TabPanel } from '@mui/lab';
import {
  Accordion,
  AccordionDetails,
  AccordionSummary,
  Alert,
  AlertTitle,
  Stack,
  Tab,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { useCallback, useMemo, useState } from 'react';

export interface EquifaxPPSRDetailsProps {
  equifaxId: string | null;
  date: string;
  user: string;
  numberType?: string | null;
  searchTerm: string;
  collateralClass: string;
  validateVIN: boolean;
  attachments: PpsrAttachmentsType[];
  restrictionDetail?: string;
}

export const EquifaxPPSRDetails = ({
  numberType,
  searchTerm,
  user,
  date,
  equifaxId,
  validateVIN,
  collateralClass,
  attachments,
  restrictionDetail,
}: EquifaxPPSRDetailsProps) => {
  const [tabValue, setTabValue] = useState(EquifaxPPSRDetailsTabs.certificate);
  const [expanded, setExpanded] = useState(attachments[0]?.registrationNumber ?? false);

  const handleAccordionChange = useCallback(
    (panel: string, newExpanded: boolean) => {
      setExpanded(newExpanded ? panel : false);
    },
    [setExpanded]
  );

  const searchCertificate = useMemo<PpsrAttachmentsType | undefined>(
    () => attachments.find((attachement) => attachement.description === EQUIFAX_PPSR_SEARCH_CERTIFICATE),
    [attachments]
  );

  const filteredAttachments = useMemo<PpsrAttachmentsType[]>(
    () => attachments.filter((attachement) => attachement.description !== EQUIFAX_PPSR_SEARCH_CERTIFICATE),
    [attachments]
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
        <KeyValue keyText={'Collateral Class'} valueText={collateralClass} />
        <KeyValue keyText={'Serial Number Type'} valueText={`${numberType} ${validateVIN ? '(Validated)' : ''}`} />
        <KeyValue keyText={'Serial Number'} valueText={searchTerm} />
      </LayoutGrid>

      {attachments.map((attachment) => (
        <Accordion
          key={attachment.registrationNumber}
          expanded={expanded === attachment.registrationNumber}
          onChange={(_e, value) => handleAccordionChange(attachment.registrationNumber, value)}
        >
          <AccordionSummary expandIcon={<ExpandMore />}>
            <Typography>Registration Number: {attachment.registrationNumber}</Typography>
          </AccordionSummary>

          <AccordionDetails sx={{ p: 0 }}>
            {!!restrictionDetail && (
              <Alert severity="warning">
                <AlertTitle>PPSR Restricted</AlertTitle>
                <Typography variant="body2">{restrictionDetail}</Typography>
              </Alert>
            )}
            <TabContext value={tabValue}>
              <TabList onChange={(_e, value) => setTabValue(value)} sx={{ borderBottom: 1, borderColor: 'divider' }}>
                <Tab value={EquifaxPPSRDetailsTabs.certificate} label="Search Certificate" />
                <Tab value={EquifaxPPSRDetailsTabs.attachments} label={`Attachments - ${filteredAttachments.length}`} />
              </TabList>
              <TabPanel value={EquifaxPPSRDetailsTabs.certificate} sx={{ padding: 0 }}>
                {searchCertificate ? (
                  <Stack height={'600px'}>
                    <PdfEmbed file={searchCertificate.link ?? ''} />
                  </Stack>
                ) : (
                  <Stack alignItems={'center'} py={2}>
                    <Typography>No Search Certificate</Typography>
                  </Stack>
                )}
              </TabPanel>
              <TabPanel value={EquifaxPPSRDetailsTabs.attachments} sx={{ padding: 0 }}>
                <TableContainer>
                  <Table>
                    <TableHead>
                      <TableRow>
                        <TableCell width={'35%'}>File Name</TableCell>
                        <TableCell width={'50%'}>Description</TableCell>
                        <TableCell>File Size</TableCell>
                      </TableRow>
                    </TableHead>
                    <TableBody>
                      {filteredAttachments?.map((attachement, index) => (
                        <TableRow key={index}>
                          <TableCell>{attachement.fileName}</TableCell>
                          <TableCell>{attachement.description}</TableCell>
                          <TableCell>{attachement.fileSize}</TableCell>
                        </TableRow>
                      ))}
                    </TableBody>
                  </Table>
                </TableContainer>
              </TabPanel>
            </TabContext>
          </AccordionDetails>
        </Accordion>
      ))}
    </Stack>
  );
};
