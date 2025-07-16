import { Stack, Typography } from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { PageContainer, PageContent, PageHeader, UploadDocument } from '@nodifi/ui';
import { useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

const ViewDocumentCollectionRequest = () => {
  const { hashId } = useParams();

  const previouslyUploaded = useMemo(() => ['foo.png', 'bar.pdf', 'baz.txt'], []);

  const [fileCount, setFileCount] = useState(0);

  const filesWithPreviouslyUploaded = useMemo(
    () => fileCount + previouslyUploaded.length,
    [fileCount, previouslyUploaded]
  );

  return (
    <PageContainer size="sm">
      <PageHeader mt={0} mb={4}>
        <Typography variant="h2">Document Collection</Typography>
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Typography>File Count: {filesWithPreviouslyUploaded}</Typography>
          <UploadDocument
            hashId={hashId ?? ''}
            type={DocumentCollectionEnumsDocumentType.Payslip}
            previouslyUploaded={previouslyUploaded}
            onChange={(files) => setFileCount(files.length)}
          />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default ViewDocumentCollectionRequest;
