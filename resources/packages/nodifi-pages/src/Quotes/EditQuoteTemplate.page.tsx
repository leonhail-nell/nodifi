import { EditQuoteTemplate, useGetQuote } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const EditQuoteTemplatePage = () => {
  const { id } = useParams();
  const quoteTemplate = useGetQuote(id);
  const hasExistingId = !!id;

  return <EditQuoteTemplate quoteTemplate={quoteTemplate.data} isNewTemplate={!hasExistingId} />;
};

export default EditQuoteTemplatePage;
