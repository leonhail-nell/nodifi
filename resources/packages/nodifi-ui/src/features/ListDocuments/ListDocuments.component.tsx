import { NavigationCard } from '@/components';
import { useDocuments } from '@/hooks';
import { TypeOfEnumsDocument } from '@/types/enums';
import DocumentScanner from '@mui/icons-material/DocumentScanner';
import { CircularProgress, Grid, Typography } from '@mui/material';
import { ReactElement, useCallback, useMemo } from 'react';
import { Descriptions, DocumentsToDisplay, ListDocumentsProps } from './ListDocuments.types';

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
