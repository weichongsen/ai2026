/**
 * 【文件名：static/js/ajax_request.js】
 * 统一Ajax请求封装（前端禁止直连Supabase，全部走PHP后端API）
 */
var Ajax = (function() {
    'use strict';

    function request(method, url, data, callback, errorCallback) {
        var xhr = new XMLHttpRequest();
        xhr.open(method, url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        if (method === 'POST') {
            if (data instanceof FormData) {
                // FormData不设置Content-Type，浏览器自动处理
            } else {
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            }
        }

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        var json = JSON.parse(xhr.responseText);
                        if (callback) callback(json);
                    } catch (e) {
                        if (callback) callback({ code: 500, message: 'JSON解析失败', raw: xhr.responseText });
                    }
                } else {
                    if (xhr.status === 401) {
                        if (!window._redirectingToLogin) {
                            window._redirectingToLogin = true;
                            alert('登录已过期，请重新登录');
                            location.href = '/index.php?action=login';
                        }
                        return;
                    }
                    if (errorCallback) {
                        errorCallback(xhr.status, xhr.responseText);
                    } else if (callback) {
                        callback({ code: xhr.status, message: '请求失败 HTTP ' + xhr.status });
                    }
                }
            }
        };

        xhr.onerror = function() {
            if (errorCallback) {
                errorCallback(0, '网络错误');
            } else if (callback) {
                callback({ code: 0, message: '网络连接失败' });
            }
        };

        if (data instanceof FormData) {
            xhr.send(data);
        } else if (data) {
            var params = [];
            for (var key in data) {
                if (data.hasOwnProperty(key)) {
                    params.push(encodeURIComponent(key) + '=' + encodeURIComponent(data[key]));
                }
            }
            xhr.send(params.join('&'));
        } else {
            xhr.send();
        }
    }

    return {
        get: function(url, callback, errorCallback) {
            request('GET', url, null, callback, errorCallback);
        },
        post: function(url, data, callback, errorCallback) {
            request('POST', url, data, callback, errorCallback);
        },
        upload: function(url, formData, callback, errorCallback) {
            request('POST', url, formData, callback, errorCallback);
        }
    };
})();
