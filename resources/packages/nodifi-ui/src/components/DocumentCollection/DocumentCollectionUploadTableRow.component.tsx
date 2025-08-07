import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import { Collapse, IconButton, TableBody, TableCell, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { LayoutGrid, UploadDocument } from '@nodifi/ui';
import { useMemo, useState } from 'react';
import { Motion } from '../common/Motion';
import { StyledTableRow } from '../Tables/StyledTableRow.component';

interface DocumentCollectionUploadTableRowProps {
  hashId: string;
  subjectId: string;
  isForBusiness: boolean;
  document: App.DocumentCollection.Data.Responses.RequestedDocument;
  noBorderBottom?: boolean;
}

export const DocumentCollectionUploadTableRow = ({
  hashId,
  subjectId,
  isForBusiness,
  document,
  noBorderBottom,
}: DocumentCollectionUploadTableRowProps) => {
  const [open, setOpen] = useState(true);
  const [fileCount, setFileCount] = useState(0);

  const documentName = useMemo(
    () => (document.type === DocumentCollectionEnumsDocumentType.Custom ? document.name : document.type),
    [document]
  );

  const documentDescription = useMemo(() => {
    if (document.type === DocumentCollectionEnumsDocumentType.Custom) {
      return document.description;
    }
    if (
      isForBusiness &&
      (document.type === DocumentCollectionEnumsDocumentType.TaxReturn ||
        document.type === DocumentCollectionEnumsDocumentType.CertifiedTrustDeed)
    ) {
      return t(`entity.${document.type}`, { ns: 'documentCollection' });
    }

    return t(`individual.${document.type}`, { ns: 'documentCollection' });
  }, [document.type, document.description, isForBusiness]);

  const extraUploadData = useMemo(
    () => ({
      ...(document.type === DocumentCollectionEnumsDocumentType.Custom ? { name: document.name } : {}),
      ...(isForBusiness ? { businessId: subjectId } : { personId: subjectId }),
    }),
    [document.type, document.name, subjectId, isForBusiness]
  );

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
          <Typography>{`${fileCount + document.files.length} ${fileCount + document.files.length === 1 ? 'File' : 'Files'}`}</Typography>
        </TableCell>
        <TableCell align={'right'} width={10}>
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
                id={document.id}
                hashId={hashId}
                type={document.type}
                previouslyUploaded={document.files}
                onChange={(files) => setFileCount(files.length)}
                extraUploadData={extraUploadData}
              />
            </LayoutGrid>
          </Collapse>
        </TableCell>
      </StyledTableRow>
    </TableBody>
  );
};
