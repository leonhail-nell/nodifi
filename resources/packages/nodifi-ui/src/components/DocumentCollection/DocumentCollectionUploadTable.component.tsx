import { Stack, Table, TableContainer } from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import {
  DocumentCollectionEntityIdentificationOptions,
  DocumentCollectionEntityIncomeOptions,
  DocumentCollectionIndividualIdentificationOptions,
  DocumentCollectionIndividualIncomeOptions,
  DocumentCollectionType,
  DocumentCollectionUploadTableRow,
  KeyOfDocumentCollectionType,
} from '@nodifi/ui';
import { useMemo } from 'react';

interface DocumentCollectionUploadTableProps {
  hashId: string;
  subject: App.DocumentCollection.Data.Responses.SubjectData;
  documentType: KeyOfDocumentCollectionType;
}

export const DocumentCollectionUploadTable = ({
  hashId,
  subject,
  documentType,
}: DocumentCollectionUploadTableProps) => {
  const documentTypes = useMemo(() => {
    if (documentType === DocumentCollectionType.identification) {
      return subject.isForBusiness
        ? DocumentCollectionEntityIdentificationOptions.map((doc) => doc.value)
        : DocumentCollectionIndividualIdentificationOptions.map((doc) => doc.value);
    } else if (documentType === DocumentCollectionType.income) {
      return subject.isForBusiness
        ? DocumentCollectionEntityIncomeOptions.map((doc) => doc.value)
        : DocumentCollectionIndividualIncomeOptions.map((doc) => doc.value);
    } else {
      return [DocumentCollectionEnumsDocumentType.Custom];
    }
  }, [documentType, subject.isForBusiness]);

  const requestedDocuments = useMemo(() => {
    return subject.requestedDocuments.filter((doc) => {
      return documentTypes.find((option) => option === doc.type);
    });
  }, [subject, documentTypes]);

  return (
    <Stack spacing={2}>
      <TableContainer>
        <Table>
          {requestedDocuments.map((document, index) => (
            <DocumentCollectionUploadTableRow
              hashId={hashId}
              subjectId={subject.id}
              isForBusiness={subject.isForBusiness}
              document={document}
              key={document.id}
              noBorderBottom={requestedDocuments.length === index + 1}
            />
          ))}
        </Table>
      </TableContainer>
    </Stack>
  );
};
