import { EnablementEnumsIndividualDetailsStatus } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Enablement.Data.IndividualDetailsData> {
  protected override definition() {
    return {
      id: faker.string.uuid(),
      name: faker.name.fullName(),
      email: faker.internet.email(),
      mobileNumber: faker.phone.number(),
      role: 'Applicant',
      privacyStatement: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      creditGuide: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      factFind: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      bid: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
      cpdd: faker.helpers.arrayElement(Object.values(EnablementEnumsIndividualDetailsStatus)),
    };
  }
}

export const IndividualDetailsDataFactory = new Factory();
