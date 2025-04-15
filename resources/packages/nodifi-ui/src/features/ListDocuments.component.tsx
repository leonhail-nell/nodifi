import DocumentScanner from '@mui/icons-material/DocumentScanner';
import { CircularProgress, Grid, Typography } from '@mui/material';
import { EnumsDocument, TypeOfEnumsDocument } from '@nodifi/types';
import { ReactElement, useCallback, useMemo } from 'react';
import { NavigationCard } from '../components';
import { useDocuments } from '../hooks';

const Descriptions: Partial<Record<TypeOfEnumsDocument, string>> = {
  [EnumsDocument.TaxInvoiceRequest]:
    'Quickly generate email content when requesting a dealer’s tax invoice for a purchase.',
  [EnumsDocument.BrokerageAndOriginationFeeInvoice]:
    'Generates a tax invoice document which can be used for brokerage or origination fees.',
  [EnumsDocument.BestInterestDutyDocument]:
    'A legal agreement that obligates a party to act in the best interests of another party, often in financial or fiduciary contexts.',
  [EnumsDocument.CreditProposalDisclosureDocument]:
    'A formal statement providing detailed information about a proposed credit agreement, typically disclosing the terms, interest rates, fees, and potential risks involved.',
} as const;

const DocumentsToDisplay: TypeOfEnumsDocument[] = [
  EnumsDocument.TaxInvoiceRequest,
  EnumsDocument.BrokerageAndOriginationFeeInvoice,
];

interface ListDocumentsProps {
  applicationGuid: string;
  onDocumentClick: (document: TypeOfEnumsDocument) => void;
}

export const ListDocuments = ({ applicationGuid, onDocumentClick }: ListDocumentsProps): ReactElement => {
  const { data: documents, isLoading } = useDocuments(applicationGuid);

  const descriptionMap = useCallback((document: TypeOfEnumsDocument) => {
    return Descriptions[document] ?? `Generate a ${document}.`;
  }, []);

  const documentsToDisplay = useMemo(() => documents?.filter((d) => DocumentsToDisplay.includes(d)) ?? [], [documents]);

  if (isLoading) {
    return <CircularProgress />;
  }

  return (
    <>
      <Typography marginBottom={3} variant="body2">
        Select a document template below to generate.
      </Typography>

      <Grid container rowSpacing={2} columnSpacing={2}>
        {documentsToDisplay.map((document) => (
          <Grid item xs={12} sm={6} lg={6} key={document}>
            <NavigationCard
              title={document}
              description={descriptionMap(document)}
              variant="outlined"
              icon={DocumentScanner}
              onClick={() => onDocumentClick(document)}
              noWrapText={false}
            ></NavigationCard>
          </Grid>
        ))}
      </Grid>
    </>
  );
};
