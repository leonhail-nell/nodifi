import { useParams } from 'react-router-dom';
import { EditQuoteTemplate } from '../../components';
import { useGetQuote } from '../../hooks';

export const EditQuoteTemplatePage = () => {
  const { id } = useParams();
  const quoteTemplate = useGetQuote(id);
  const hasExistingId = !!id;

  return <EditQuoteTemplate quoteTemplate={quoteTemplate.data} isNewTemplate={!hasExistingId} />;
};
export default EditQuoteTemplatePage;
