import ChevronRightOutlined from '@mui/icons-material/ChevronRightOutlined';
import { ListItem, ListItemButton, ListItemText, Stack, Typography } from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { useMemo } from 'react';
import {
  DocumentCollectionEntityIdentificationOptions,
  DocumentCollectionEntityIncomeOptions,
  DocumentCollectionIndividualIdentificationOptions,
  DocumentCollectionIndividualIncomeOptions,
  DocumentCollectionType,
  DocumentCollectionTypeOptions,
  TypeOfDocumentCollectionType,
} from '../../constants';

interface DocumentCollectionSubjectsListItemProps {
  documentType: TypeOfDocumentCollectionType;
  subject: App.DocumentCollection.Data.Responses.SubjectData;
  onClick: (type: string, subject: string) => void;
  noBorderBottom?: boolean;
}

export const DocumentCollectionSubjectsListItem = ({
  documentType,
  subject,
  onClick,
  noBorderBottom,
}: DocumentCollectionSubjectsListItemProps) => {
  const documentName = useMemo(
    () => DocumentCollectionTypeOptions.find((option) => option.value === documentType)?.label ?? '',
    [documentType]
  );

  const documentOptions = useMemo(() => {
    if (documentType === DocumentCollectionType.identification) {
      return subject.isForBusiness
        ? DocumentCollectionEntityIdentificationOptions
        : DocumentCollectionIndividualIdentificationOptions;
    }
    if (documentType === DocumentCollectionType.income) {
      return subject.isForBusiness ? DocumentCollectionEntityIncomeOptions : DocumentCollectionIndividualIncomeOptions;
    }

    return [DocumentCollectionEnumsDocumentType.Custom];
  }, [subject.isForBusiness, documentType]);

  const countRequestedDocuments = useMemo(
    () => subject.requestedDocuments.filter((doc) => documentOptions.find((option) => option === doc.type)).length,
    [subject.requestedDocuments, documentOptions]
  );

  return (
    <ListItem disablePadding divider={!noBorderBottom}>
      <ListItemButton onClick={() => onClick('identification', subject.id)} dense sx={{ py: '7px' }}>
        <ListItemText>
          <Stack direction={'row'} spacing={1} alignItems={'start'} justifyContent={'space-between'}>
            <Typography flexGrow={1}>{documentName}</Typography>
            <Typography color="textSecondary" noWrap display={'flex'} alignItems={'center'} gap={1}>
              {countRequestedDocuments > 1
                ? `${countRequestedDocuments} documents`
                : `${countRequestedDocuments} document`}
              <ChevronRightOutlined />
            </Typography>
          </Stack>
        </ListItemText>
      </ListItemButton>
    </ListItem>
  );
};
