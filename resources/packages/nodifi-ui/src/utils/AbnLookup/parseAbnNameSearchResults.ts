import { type TypeOfEnumsAbrEntityStatus, type TypeOfEnumsAuState } from '@/types/enums';
import { createId, formatAbnAcn } from '@/utils';

export interface ParseNameSearchResultsInterface {
  id: string;
  name: string;
  abn: string;
  type: string;
  status: TypeOfEnumsAbrEntityStatus;
  state: TypeOfEnumsAuState;
  postcode: string;
}

export const parseAbnNameSearchResults = <T extends App.Nodifi.Abr.Data.SearchResult>(
  results?: T[]
): ParseNameSearchResultsInterface[] | undefined => {
  return results?.map((result: T): ParseNameSearchResultsInterface => {
    const { name, type } = getNameValue(result);
    return {
      id: createId(),
      name: name,
      abn: formatAbnAcn(getKeyValue(result, 'ABN', 'identifierValue')),
      type: type,
      status: getKeyValue(result, 'ABN', 'identifierStatus') as TypeOfEnumsAbrEntityStatus,
      state: getKeyValue(result, 'mainBusinessPhysicalAddress', 'stateCode') as TypeOfEnumsAuState,
      postcode: getKeyValue(result, 'mainBusinessPhysicalAddress', 'postcode'),
    };
  });
};

const getKeyValue = <K extends App.Nodifi.Abr.Data.SearchResult>(result: K, dataKey: keyof K, key: string) => {
  const data = result[dataKey];
  return Array.isArray(data) && data.length > 0
    ? data
        .map((v) => v[key])
        .filter(Boolean)
        .join('')
    : '';
};

const getNameValue = <T extends App.Nodifi.Abr.Data.SearchResult>(result: T) => {
  const dataKeys = ['legalName', 'mainName', 'businessName', 'mainTradingName', 'otherTradingName'];
  const dataFields = ['organisationName', 'fullName', 'givenName'];

  const nameInfo = dataKeys
    .map((key) => {
      const data = result[key as keyof T];
      const name =
        Array.isArray(data) && data.length > 0
          ? data
              .map((v) =>
                dataFields
                  .map((k) => v[k])
                  .filter(Boolean)
                  .find(Boolean)
              )
              .find(Boolean)
          : '';
      return name ? { name, type: getNameType(key) } : null;
    })
    .filter(Boolean)
    .find(Boolean);

  return nameInfo || { name: '', type: 'Other Name' };
};

const getNameType = (key: string) => {
  switch (key) {
    case 'mainName':
      return 'Entity Name';
    case 'businessName':
      return 'Business Name (Historical)';
    case 'mainTradingName':
      return 'Trading Name';
    default:
      return 'Other Name';
  }
};
