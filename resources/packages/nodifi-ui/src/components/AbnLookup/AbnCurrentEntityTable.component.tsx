import ContentCopy from '@mui/icons-material/ContentCopy';
import TaskAlt from '@mui/icons-material/TaskAlt';
import { Table, TableBody, TableCell, TableContainer, TableRow, Typography } from '@mui/material';
import { getAbnCurrentEntityTable } from '@nodifi/utils';
import { useCallback, useState } from 'react';
import { AbnBusinessDetailsCurrent } from '../../constants';

export const AbnCurrentEntityTable = ({
  businessEntityDetails,
}: {
  businessEntityDetails: App.Nodifi.Abr.Data.BusinessEntity;
}) => {
  const [copied, setCopied] = useState(-1);

  const handleCopyRow = useCallback(
    (id: string, index: number) => {
      const htmlContent = document.getElementById(id);
      if (htmlContent) {
        navigator.clipboard.writeText(htmlContent.innerText).then(() => setCopied(index));
      }
    },
    [setCopied]
  );

  return (
    <TableContainer>
      <Table sx={{ '& tr:last-child td': { borderBottom: 'none' } }}>
        <TableBody>
          {getAbnCurrentEntityTable(businessEntityDetails, AbnBusinessDetailsCurrent).map((entity, index) => {
            return (
              entity.data && (
                <TableRow
                  id={`current-business-details-${index}`}
                  key={`current-business-details-${index}`}
                  onClick={() => handleCopyRow(`current-business-details-${index}`, index)}
                >
                  <TableCell>
                    <Typography color={'text.secondary'}>{entity.headerText}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>{entity.data}</TableCell>
                  <TableCell>
                    {copied === index ? (
                      <TaskAlt fontSize="small" sx={(theme) => ({ color: theme.palette.success.main })} />
                    ) : (
                      <ContentCopy fontSize="small" sx={(theme) => ({ color: theme.palette.text.secondary })} />
                    )}
                  </TableCell>
                </TableRow>
              )
            );
          })}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
