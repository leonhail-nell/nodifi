import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import { Collapse, IconButton, TableBody, TableCell, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { LayoutGrid, UploadDocument } from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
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
  const [open, setOpen] = useState<number[]>([]);
  const [fileCount, setFileCount] = useState(0);

  const handleClick = useCallback(
    (docId: number) => {
      setOpen((prev) => (prev.includes(docId) ? prev.filter((id) => id !== docId) : [...prev, docId]));
    },
    [setOpen]
  );

  const documentName = useMemo(
    () => (document.type === DocumentCollectionEnumsDocumentType.Custom ? document.name : document.type),
    [document]
  );

  return (
    <TableBody>
      <StyledTableRow noCursor noHover noBorderBottom>
        <TableCell sx={{ pl: 0 }}>
          <Typography variant="body2">{documentName}</Typography>
        </TableCell>
        <TableCell align={'right'}>
          <Typography>{`${fileCount + document.files.length} ${fileCount + document.files.length === 1 ? 'File' : 'Files'}`}</Typography>
        </TableCell>
        <TableCell align={'right'} width={10}>
          <IconButton
            size={'small'}
            onClick={(e) => {
              e.stopPropagation();
              handleClick(document.id);
            }}
          >
            <Motion type="rotate" animate={open.includes(document.id)}>
              <ExpandMoreOutlined fontSize={'small'} />
            </Motion>
          </IconButton>
        </TableCell>
      </StyledTableRow>
      <StyledTableRow noCursor noHover noBorderBottom={noBorderBottom}>
        <TableCell colSpan={3} sx={{ p: '0 !important' }}>
          <Collapse in={open.includes(document.id)} timeout="auto" unmountOnExit={false}>
            <LayoutGrid breakPoints={{ xs: 12, md: 6 }} rowSpacing={3} columnSpacing={3} mb={2}>
              <Typography whiteSpace={'pre-line'} color="textSecondary">
                {document.type === DocumentCollectionEnumsDocumentType.Custom
                  ? document.description
                  : t(document.type, { ns: 'documentCollection' })}
              </Typography>
              <UploadDocument
                id={document.id}
                subjectId={subjectId}
                isForBusiness={isForBusiness}
                hashId={hashId}
                type={document.type}
                name={document.name}
                previouslyUploaded={document.files}
                onChange={(files) => setFileCount(files.length)}
              />
            </LayoutGrid>
          </Collapse>
        </TableCell>
      </StyledTableRow>
    </TableBody>
  );
};
