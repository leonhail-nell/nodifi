import { brokerHub as paths } from '@nodifi/paths/shared/brokerHub.paths';
import { LenderResource } from '@nodifi/types';
import {
  BrokerHubLenderResourcesSinglePageContent,
  LoadingStatus,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useLenderResources,
} from '@nodifi/ui';
import { useCallback, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router';
import { BusinessContactsProps, IndividualContactsData } from './BrokerHub.page';

const LenderResourcesSingle = () => {
  const [lender, setLender] = useState<LenderResource | null>(null);
  const [businessContacts, setBusinessContacts] = useState<BusinessContactsProps | null>(null);
  const [value, setValue] = useState('1');
  const [individualContacts, setIndividualContacts] = useState<IndividualContactsData>({});
  const [tags, setTags] = useState<string[]>([]);

  const params = useParams();
  const navigate = useNavigate();
  const { data, status } = useLenderResources({ type: 'knowledge' });

  const handleChange = useCallback((newValue: string) => {
    setValue(newValue);
  }, []);

  useEffect(() => {
    if (status === LoadingStatus.Pending) return;

    const lenderData: LenderResource | undefined = data?.data.find((item) => {
      return item.name === params.lender;
    });

    if (lenderData) {
      setLender(lenderData);

      setBusinessContacts({
        abn: '',
        acn: '',
        brokerSupport: lenderData.contacts['Broker Support'] || [],
        customerSupport: lenderData.contacts['Customer Support'] || [],
      });

      setIndividualContacts(lenderData.contacts['Individual']);
      setTags(lenderData.tags);
    }
  }, [status, data, params]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack label="Lenders" buttonProps={{ onClick: () => navigate(paths.brokerHub.href()) }} />
          }
          title={`${lender?.name ?? ''} Resources`}
        />
      </PageHeader>

      {lender && (
        <PageContent>
          <BrokerHubLenderResourcesSinglePageContent
            lender={lender}
            businessContacts={businessContacts}
            value={value}
            individualContacts={individualContacts}
            tags={tags}
            onChange={handleChange}
          />
        </PageContent>
      )}
    </PageContainer>
  );
};

export default LenderResourcesSingle;
