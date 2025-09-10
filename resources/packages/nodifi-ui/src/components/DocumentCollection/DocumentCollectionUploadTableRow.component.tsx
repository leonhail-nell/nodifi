import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import { Collapse, IconButton, TableBody, TableCell, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { useMemo, useState } from 'react';
import { Control, UseFormSetValue, useWatch } from 'react-hook-form';
import { DocumentCollectionUploadFormSchema } from '../../schemas';
import { TypeOfDocumentCollectionEntityOptions, TypeOfDocumentCollectionIndividualOptions } from '../../types';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { Motion } from '../common/Motion';
import { StyledTableRow } from '../Tables/StyledTableRow.component';
import { UploadDocument } from './UploadDocument.component';

interface DocumentCollectionUploadTableRowProps {
  subject: App.DocumentCollection.Data.Responses.SubjectData;
  document: App.DocumentCollection.Data.Responses.RequestedDocument;
  noBorderBottom?: boolean;
  control: Control<DocumentCollectionUploadFormSchema>;
  setValue: UseFormSetValue<DocumentCollectionUploadFormSchema>;
}

export const DocumentCollectionUploadTableRow = ({
  subject,
  document,
  noBorderBottom,
  control,
  setValue,
}: DocumentCollectionUploadTableRowProps) => {
  const [open, setOpen] = useState(true);

  const files = useWatch({
    control,
    name: 'files',
  });

  const fileCount = useMemo(
    () => files.filter((f) => f.type === document.type && f.subjectId === subject.id).length,
    [files, document, subject]
  );

  const documentName = useMemo(
    () =>
      document.type === DocumentCollectionEnumsDocumentType.Custom
        ? document.name
        : t(`label.${document.type}`, { ns: 'documentCollection' }),
    [document]
  );

  const documentDescription = useMemo(() => {
    if (document.type === DocumentCollectionEnumsDocumentType.Custom) {
      return document.description;
    }

    if (subject.isForBusiness) {
      return t(`entity.${document.type as TypeOfDocumentCollectionEntityOptions}`, { ns: 'documentCollection' });
    }

    return t(`individual.${document.type as TypeOfDocumentCollectionIndividualOptions}`, { ns: 'documentCollection' });
  }, [document.type, document.description, subject]);

  return (
    <TableBody>
      <StyledTableRow
        noHover
        noBorderBottom
        onClick={() => {
          setOpen(!open);
        }}
      >
        <TableCell sx={{ pl: 0 }}>
          <Typography variant="body2">{documentName}</Typography>
        </TableCell>
        <TableCell align={'right'}>
          <Typography>{`${fileCount} ${fileCount === 1 ? 'File' : 'Files'}`}</Typography>
        </TableCell>
        <TableCell align={'right'} width={10} sx={{ px: 0 }}>
          <IconButton size={'small'} disableRipple>
            <Motion type="rotate" animate={open}>
              <ExpandMoreOutlined fontSize={'small'} />
            </Motion>
          </IconButton>
        </TableCell>
      </StyledTableRow>
      <StyledTableRow noCursor noHover noBorderBottom={noBorderBottom}>
        <TableCell colSpan={3} sx={{ p: '0 !important' }}>
          <Collapse in={open} timeout="auto" unmountOnExit={false}>
            <LayoutGrid breakPoints={{ xs: 12, md: 6 }} rowSpacing={3} columnSpacing={3} mb={2}>
              <Typography whiteSpace={'pre-line'} color="textSecondary">
                {documentDescription}
              </Typography>
              <UploadDocument
                type={document.type}
                onFilesSelected={(uploadFiles) =>
                  setValue('files', [
                    ...files,
                    ...uploadFiles.map<DocumentCollectionUploadFormSchema['files'][0]>((file) => ({
                      subjectId: subject.id,
                      subjectType: subject.isForBusiness ? 'entity' : 'individual',
                      subjectName: subject.name,
                      type: document.type,
                      name: document.name,
                      file,
                    })),
                  ])
                }
                onFileDeleted={(uploadFile) =>
                  setValue(
                    'files',
                    files.filter((f) => f.file !== uploadFile)
                  )
                }
              />
            </LayoutGrid>
          </Collapse>
        </TableCell>
      </StyledTableRow>
    </TableBody>
  );
};
