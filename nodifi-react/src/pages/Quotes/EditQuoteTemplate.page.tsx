import { EditQuoteTemplate } from '@/components';
import { useGetQuote } from '@/hooks';
import { Container } from '@mui/material';
import { useParams } from 'react-router-dom';

export const EditQuoteTemplatePage = () => {
  const { id } = useParams();
  const quoteTemplate = useGetQuote(Number(id));
  const hasExistingId = !!id;

  return (
    <Container maxWidth={'md'}>
      <EditQuoteTemplate quoteTemplate={quoteTemplate.data} isNewTemplate={!hasExistingId} />
    </Container>
  );
};
