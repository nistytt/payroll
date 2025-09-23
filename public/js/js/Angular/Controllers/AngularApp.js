var demoApp = angular.module('demoApp', []);

demoApp.run(['$rootScope', function ($rootScope) {
	$rootScope.content = 'Default content';
}]);

demoApp.filter('trustAsHtml', function($sce) {
	return $sce.trustAsHtml; 
});

demoApp.directive('fileModel', ['$parse','$q', function ($parse, $q) {
    return {
        restrict: "A",
        link: function(scope, element, attrs) {
            var model = $parse(attrs.fileModel),
            modelSetter = model.assign;
            element.bind("change", function() {
                scope.$apply(function() {
                    var file = element[0].files[0];
                    getFileBuffer(file).then(function(resp) {
                        var data = {File: resp, Name: file['name'], Size: file['size']};
                        modelSetter(scope, data);
                    });
                });
            });
        }
    }
    function getFileBuffer(file) {
        var deferred = new $q.defer();
        var reader = new FileReader();
        reader.onloadend = function(e) {
            deferred.resolve(e.target.result);
        };
        reader.onerror = function(e) {
            deferred.reject(e.target.error);
        };
        reader.readAsDataURL(file);
        return deferred.promise;
    }
}]);

demoApp.directive('onlyDigits', function () {
    return {
        restrict: 'A',
        require: '?ngModel',
        link: function (scope, element, attrs, modelCtrl) {
            modelCtrl.$parsers.push(function (inputValue) {
                if (inputValue == undefined) return '';
                var transformedInput = inputValue.replace(/[^0-9]/g, '');
                if (transformedInput !== inputValue) {
                    modelCtrl.$setViewValue(transformedInput);
                    modelCtrl.$render();
                }
                return transformedInput;
            });
        }
    };
});

demoApp.directive('datePicker', function() {
	return {
		require: 'ngModel',
		link: function (scope, element, attrs, ngModelCtrl) {
			element.datepicker({				
				'dateFormat': "dd-mm-yy"			
			});
		}
	}
});

demoApp.directive('phoneInput', function($filter, $browser) {
    return {
        require: 'ngModel',
        link: function($scope, $element, $attrs, ngModelCtrl) {
            var listener = function() {
                var value = $element.val().replace(/[^0-9]/g, '');
                $element.val($filter('tel')(value, false));
            };

            // This runs when we update the text field
            ngModelCtrl.$parsers.push(function(viewValue) {
                return viewValue.replace(/[^0-9]/g, '').slice(0,15);
            });

            // This runs when the model gets updated on the scope directly and keeps our view in sync
            ngModelCtrl.$render = function() {
                $element.val($filter('tel')(ngModelCtrl.$viewValue, false));
            };

            $element.bind('change', listener);
            $element.bind('keydown', function(event) {
                var key = event.keyCode;
                // If the keys include the CTRL, SHIFT, ALT, or META keys, or the arrow keys, do nothing.
                // This lets us support copy and paste too
                if (key == 91 || (15 < key && key < 19) || (37 <= key && key <= 40)){
                    return;
                }
                $browser.defer(listener); // Have to do this or changes don't get picked up properly
            });

            $element.bind('paste cut', function() {
                $browser.defer(listener);
            });
        }

    };
});
demoApp.filter('tel', function () {
    return function (tel) {
        if (!tel) { return ''; }

        var value = tel.toString().trim().replace(/^\+/, '');

        if (value.match(/[^0-9]/)) {
            return tel;
        }

        var country, city, number;

        switch (value.length) {
            case 1:
            case 2:
            case 3:
                city = value;
                break;

            default:
                city = value.slice(0, 2);
                number = value.slice(2);
        }

        if(number){
            if(number.length>5){
                number = number.slice(0, 5) + '-' + number.slice(5,10);
            }
            else{
                number = number;
            }

            return ("(+" + city + ") " + number).trim();
        }
        else{
            if(city.length>1){
                return "(+" + city;
            }
        }

    };
});

demoApp.directive('aadharInput', function($filter, $browser) {
    return {
        require: 'ngModel',
        link: function($scope, $element, $attrs, ngModelCtrl) {
            var listener = function() {
                var value = $element.val().replace(/[^0-9]/g, '');
                $element.val($filter('aadhar')(value, false));
            };

            // This runs when we update the text field
            ngModelCtrl.$parsers.push(function(viewValue) {
                return viewValue.replace(/[^0-9]/g, '').slice(0,14);
            });

            // This runs when the model gets updated on the scope directly and keeps our view in sync
            ngModelCtrl.$render = function() {
                $element.val($filter('aadhar')(ngModelCtrl.$viewValue, false));
            };

            $element.bind('change', listener);
            $element.bind('keydown', function(event) {
                var key = event.keyCode;
                // If the keys include the CTRL, SHIFT, ALT, or META keys, or the arrow keys, do nothing.
                // This lets us support copy and paste too
                if (key == 91 || (15 < key && key < 19) || (37 <= key && key <= 40)){
                    return;
                }
                $browser.defer(listener); // Have to do this or changes don't get picked up properly
            });

            $element.bind('paste cut', function() {
                $browser.defer(listener);
            });
        }

    };
});
demoApp.filter('aadhar', function () {
    return function (aadhar) {
        if (!aadhar) { return ''; }

        var value = aadhar.toString().trim().replace(/^\+/, '');

        if (value.match(/[^0-9]/)) {
            return aadhar;
        }

        var number;

        number = value;

        if(number){
            if(number.length>8){
                number = number.slice(0, 4) + '-' + number.slice(4,8) + '-' + number.slice(8);
            } else if(number.length>4){
                number = number.slice(0, 4) + '-' + number.slice(4);
            } else {
                number = number;
            }

            return number.trim();
        } else {
            return "";
        }

    };
});